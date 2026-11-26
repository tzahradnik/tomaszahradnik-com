<?php
// Příjem úvodního briefu: uloží kopii mimo webroot, pošle brief Tomášovi
// a klientovi pošle firemní kontext pro AI jako přílohu .md.
header('Content-Type: application/json; charset=utf-8');

const TO_EMAIL     = 'info@tomaszahradnik.com';
const FROM_EMAIL   = 'brief@tomaszahradnik.com';
const MAX_BYTES    = 300000;
const MAX_PER_IP   = 5;   // odeslání za hodinu z jedné IP
const MAX_PER_DAY  = 40;  // e-mailů klientům za den celkem (pojistka proti zneužití)

function out($code, $arr) { http_response_code($code); echo json_encode($arr, JSON_UNESCAPED_UNICODE); exit; }
function clean($s, $len = 20000) { return mb_substr(trim(str_replace("\0", '', (string)$s)), 0, $len); }
function enc($s) { return '=?UTF-8?B?' . base64_encode($s) . '?='; }

function send_mail($to, $subject, $text, $replyTo, $attName = null, $attBody = null, $html = null) {
  $headers = ['MIME-Version: 1.0', 'From: ' . enc('Tomáš Zahradník') . ' <' . FROM_EMAIL . '>', 'Reply-To: ' . $replyTo];
  $textPart = "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($text));
  if ($html !== null) {
    $a = '=_tza' . bin2hex(random_bytes(10));
    $content = "Content-Type: multipart/alternative; boundary=\"$a\"\r\n\r\n"
      . "--$a\r\n" . $textPart
      . "--$a\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html))
      . "--$a--\r\n";
  } else {
    $content = $textPart;
  }
  if ($attName === null) {
    // Hlavičky obsahu jdou do hlaviček e-mailu, zbytek do těla.
    [$h, $body] = explode("\r\n\r\n", $content, 2);
    foreach (explode("\r\n", $h) as $line) $headers[] = $line;
  } else {
    $b = '=_tz' . bin2hex(random_bytes(10));
    $headers[] = 'Content-Type: multipart/mixed; boundary="' . $b . '"';
    $body = "--$b\r\n" . $content
          . "--$b\r\nContent-Type: text/markdown; charset=UTF-8; name=\"$attName\"\r\nContent-Transfer-Encoding: base64\r\n"
          . "Content-Disposition: attachment; filename=\"$attName\"\r\n\r\n" . chunk_split(base64_encode($attBody)) . "--$b--\r\n";
  }
  return @mail($to, enc($subject), $body, implode("\r\n", $headers), '-f' . FROM_EMAIL);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['ok' => false, 'error' => 'method']);

$raw = file_get_contents('php://input', false, null, 0, MAX_BYTES + 1);
if ($raw === false || strlen($raw) > MAX_BYTES) out(413, ['ok' => false, 'error' => 'size']);
$d = json_decode($raw, true);
if (!is_array($d)) out(400, ['ok' => false, 'error' => 'json']);

// Honeypot: boti dostanou "ok", ale nic se neodešle.
if (!empty($d['web_hp'])) out(200, ['ok' => true]);

$name  = clean($d['jmeno'] ?? '', 200);
$role  = clean($d['funkce'] ?? '', 200);
$email = clean($d['email'] ?? '', 200);
$phone = clean($d['telefon'] ?? '', 50);
$firm  = clean($d['firma'] ?? '', 200);
$md    = clean($d['md'] ?? '', 80000);
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($d['souhlas'])) {
  out(422, ['ok' => false, 'error' => 'fields']);
}

// Úložiště mimo veřejný webroot (vedle složek web/ a sub/).
$dir = dirname(__DIR__, 2) . '/brief-data';
if (!is_dir($dir)) @mkdir($dir, 0750, true);
if (!is_dir($dir) || !is_writable($dir)) out(500, ['ok' => false, 'error' => 'storage']);

// Limit na IP.
$ipKey = $dir . '/rl_' . hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '') . '.txt';
$hits = array_filter(explode("\n", (string)@file_get_contents($ipKey)), fn($t) => $t !== '' && (int)$t > time() - 3600);
if (count($hits) >= MAX_PER_IP) out(429, ['ok' => false, 'error' => 'rate']);
$hits[] = time();
@file_put_contents($ipKey, implode("\n", $hits));

// Text briefu.
$lines = [];
$lines[] = "ÚVODNÍ BRIEF SPOLUPRÁCE";
$lines[] = "Odesláno: " . date('j. n. Y H:i');
$lines[] = "Jméno: $name" . ($role !== '' ? " ($role)" : '');
if ($firm !== '') $lines[] = "Firma: $firm";
$lines[] = "E-mail: $email";
if ($phone !== '') $lines[] = "Telefon: $phone";
$lines[] = "Souhlas s rozdělením odpovědností: ANO";
$lines[] = '';

$section = '';
foreach (array_slice((array)($d['answers'] ?? []), 0, 100) as $a) {
  $sec = clean($a['section'] ?? '', 200);
  if ($sec !== $section) { $section = $sec; $lines[] = ''; $lines[] = '=== ' . mb_strtoupper($sec) . ' ==='; }
  $lines[] = '';
  $lines[] = (int)($a['n'] ?? 0) . '. ' . clean($a['q'] ?? '', 500);
  $ans = clean($a['a'] ?? '');
  $lines[] = $ans !== '' ? $ans : '(bez odpovědi)';
}
$lines[] = '';
$lines[] = '=== PŘÍSTUPY K DISPOZICI ===';
foreach (array_slice((array)($d['access'] ?? []), 0, 30) as $c) {
  $lines[] = (!empty($c['ok']) ? '[x] ' : '[ ] ') . clean($c['label'] ?? '', 200);
}
$body = implode("\n", $lines);

$slugSrc = $firm !== '' ? $firm : $name;
$slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $slugSrc))), '-') ?: 'klient';
$stamp = date('Y-m-d_His');
@file_put_contents("$dir/{$stamp}_{$slug}.txt", $body);
$mdName = "firemni-kontext-$slug.md";
if ($md !== '') @file_put_contents("$dir/{$stamp}_{$slug}.md", $md);

// 1) Brief pro Tomáše (s .md v příloze).
$sent = send_mail(TO_EMAIL, "Nový brief: $name" . ($firm !== '' ? " ($firm)" : ''), $body, $email,
  $md !== '' ? $mdName : null, $md !== '' ? $md : null);
if (!$sent) out(500, ['ok' => false, 'error' => 'mail']);

// 2) Firemní kontext pro klienta (s denní pojistkou).
$client = null;
if ($md !== '') {
  $dayKey = "$dir/day_" . date('Y-m-d') . '.txt';
  $count = (int)@file_get_contents($dayKey);
  if ($count < MAX_PER_DAY) {
    @file_put_contents($dayKey, (string)($count + 1));
    $text = "Dobrý den,\n\n"
      . "díky za vyplněný brief. Vím, že to nebylo na pět minut. Odpovědi si v klidu projdu a do jednoho pracovního dne se vám ozvu s termínem konzultace.\n\n"
      . "Slíbil jsem bonus, tak tady je. V příloze najdete soubor $mdName. Je v něm vaše firma, zákazníci, cíle i to, co nechcete. Sepsané tak, aby tomu rozuměla umělá inteligence.\n\n"
      . "Proč to dává smysl? Obecná AI dává obecné rady. Když jí řeknete, kdo jste a pro koho pracujete, začne psát texty a nápady, které sedí přímo vám.\n\n"
      . "JAK SOUBOR POUŽÍT\n\n"
      . "1. ChatGPT: založte si Projekt a soubor do něj nahrajte. Každá konverzace v projektu pak vaši firmu zná.\n"
      . "2. Claude: založte Projekt a soubor vložte do Project knowledge.\n"
      . "3. Gemini: vytvořte si Gem a obsah souboru vložte do jeho instrukcí.\n\n"
      . "Nechce se vám nic zakládat? Stačí soubor přiložit na začátek konverzace.\n\n"
      . "CO PAK AI ZADAT\n\n"
      . "„Napiš tři varianty příspěvku na Instagram o naší novince.“\n"
      . "„Navrhni témata newsletteru na příští měsíc.“\n"
      . "„Projdi text na naší homepage. Co by našeho zákazníka mohlo odradit?“\n\n"
      . "Soubor je obyčejný text. Můžete ho kdykoli otevřít, doplnit nebo opravit. Čím přesnější, tím lepší výstupy.\n\n"
      . "A ještě jedna nepříjemná pravda: AI je skvělý pomocník, ale rozhodovat za vás nebude. To je pořád práce pro lidi. Na tu se těším s vámi.\n\n"
      . "Mějte se hezky\n\nTomáš Zahradník\nInterim CMO · Řízení marketingu\ninfo@tomaszahradnik.com · +420 774 587 771\ntomaszahradnik.com\n";
    $tpl = @file_get_contents(__DIR__ . '/email-klient.html');
    $html = $tpl ? str_replace('{{SOUBOR}}', htmlspecialchars($mdName, ENT_QUOTES, 'UTF-8'), $tpl) : null;
    $client = send_mail($email, 'Kontext vaší firmy pro AI je tady', $text, TO_EMAIL, $mdName, $md, $html);
  } else {
    $client = false;
  }
}

out(200, ['ok' => true, 'client' => $client]);
