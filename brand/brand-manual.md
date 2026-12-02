# Brand manuál – Tomáš Zahradník (pro LLM)

Verze 1.1 · 2026-12-02 · Stav: **schváleno 2026-12-02** (logo Medium 500, vedlejší písmo Geist). Zbývající otevřené body viz kap. 11.
Lidská verze: `brand/brand-manual.html`. Živá reference komponent: `brand/ui-kit.html` (zdroj pravdy pro CSS). Kontext značky: `brand-context.md`.

Tento soubor je závazný zdroj pro každý vizuální výstup (web, PDF, prezentace, sociální sítě, e-maily). Když je něco v rozporu se starším kódem (`--primary: #6A4C93`, Playfair Display, Inter Tight), platí tento soubor.

---

## 1. Značka v kostce

- Osobní značka jednoho člověka. Piš v 1. osobě jednotného čísla („řídím“, „pomáhám“), nikdy „my“ ani „naše agentura“.
- Role: „Řídím marketing pro firmy i jednotlivce. Externí CMO (krátkodobě i dlouhodobě), konzultant, stratég.“ Nepoužívej „Interim“.
- Cílovka: majitelé a CEO e-shopů a B2C firem (obrat do cca 80 mil. Kč) a jednotlivci s e-shopem.
- Klíčová myšlenka: **„Za každým číslem jsou lidi.“**
- Charakter identity: **jasná · lidská · hravá (ne směšná)**.

## 2. Logotyp

- Logo = jméno **„Tomáš Zahradník“** vysázené v **Restart Ginger**. Samostatně vedle něj existuje symbol **Průniky** (kap. 5).
- Váha: **Medium (500)**, schváleno. Záloha: SemiBold (600) pro velmi malé velikosti a tmavé plochy.
- Vždy se zapnutými alternativními znaky ss01–ss08 (i v logu). ss09 nikdy.
- Prostrkání (letter-spacing): `-0.03em`. Vždy jako „Tomáš Zahradník“ (velké první písmeno, zbytek malými), nikdy verzálkami ani kurzívou.
- Monogram pro avatar a favicon: **„tz“** malými, Restart Ginger SemiBold, letter-spacing `-0.06em`.
- Barvy loga: inkoust `#1A1520`, edo murasaki `#745399`, bílá `#FFFFFF`. Nic jiného.
- Ochranná zóna: výška písmene „T“ ze všech stran. Minimální velikost: 16 px výšky písma (obrazovka), 6 mm (tisk). Menší → monogram.
- Zakázáno: deformace, umělé naklonění, stín, přechod, obrys, fialové logo na fialovém pozadí 300–700.
- Dokud není koupená plná licence, logotyp nepřeváděj do křivek (SVG) z trial fontu.

## 3. Barvy

Jediná barva značky je **edo murasaki (江戸紫)** `#745399`: tradiční japonská modravá fialová. Nahrazuje původní `#6A4C93`.

| Token | HEX | Kontrast na #FAFAF8 | Použití |
|---|---|---|---|
| tz-purple-50 | #F7F5F9 | 1,0 | jemné pozadí |
| tz-purple-100 | #EDE9F2 | 1,2 | štítky, tagy |
| tz-purple-200 | #D8CFE2 | 1,4 | rámečky zvýrazněných boxů |
| tz-purple-300 | #BCACCD | 2,0 | fialová v tmavém režimu (text na #140E1A) |
| tz-purple-400 | #9D86B7 | 3,1 | jen dekorace, **nikdy text na světlém** |
| **tz-purple-500** | **#745399** | **5,8** | **barva značky: tlačítka, odkazy, zvýraznění, plné slidy** |
| tz-purple-600 | #5D427A | 8,0 | hover, fialový text na světlém |
| tz-purple-700 | #493460 | 10,3 | text na purple-100 |
| tz-purple-800 | #352645 | 13,3 | – |
| tz-purple-900 | #21172B | 16,4 | – |
| tz-purple-950 | #140E1A | 18,1 | tmavé pozadí, tmavý režim |

Neutrální tóny (teplé, s nádechem fialové):

| Token | HEX | Použití |
|---|---|---|
| tz-paper | #FAFAF8 | pozadí stránek a dokumentů |
| tz-paper-alt | #F3F0F6 | karty, sekce |
| tz-line | #E4DEEA | linky, rámečky |
| tz-muted | #857D90 | popisky ≥ 13 px (3,9 : 1, ne pro běžný text) |
| tz-text-2 | #554D61 | běžný text, perex |
| tz-ink | #1A1520 | nadpisy, logo |

Pravidla:
- Poměr ploch: papír ~70 %, inkoust ~18 %, fialová ~10 %, světlé fialové tóny ~2 %.
- Bílý text na `#745399` je v pořádku (6,1 : 1). Na purple-400 a světlejších nikdy.
- Žádné další barvy značky (žádné doplňkové akcenty, přechody ani neonové barvy). Pro grafy použij odstíny škály + inkoust.
- Fotky nepřebarvuj do fialova. Barvu nese layout kolem fotky.
- CMYK pro tisk: přibližně 62/73/0/0, před tiskem ověřit nátiskem.

## 4. Typografie

### Hlavní písmo: Restart Ginger (Superior Type, Vojtěch Říha)
- Použití: logo, nadpisy H1–H3, velké citáty, titulky na sítích a v PDF.
- Plná česká diakritika. Variabilní osy: `wght` 100–900, `ital` 0–10. 9 stylistických sad (ss01–ss09).
- Výchozí nastavení: weight 500 (H1, H2), 600 (H3), letter-spacing `-0.03em` (display až `-0.04em`), line-height 0,95–1,1.
- Zvýraznění slova v nadpisu: barva `#745399`, případně `font-style: oblique 10deg`. Nepodtrhávat, nepoužívat tučnější váhu.
- **Všude, kde je Restart Ginger, zapni stylistické sady ss01–ss08** (ss01 a, ss02 f, ss03 g, ss04 l, ss05 t, ss06 u, ss07 číslice 4, ss08 &). **ss09 (ozdobné tečky) nikdy nezapínej.** CSS: `font-feature-settings: var(--tz-ginger-ff)`. Figma/Keynote: OpenType → Stylistic sets 1–8.
- **Každá věta na nový řádek.** V nadpisech, titulcích a citátech v Ginger začíná každá nová věta na novém řádku (`<br>` nebo blokový `<span>`). Nikdy nenech začátek věty viset na konci řádku za tečkou předchozí věty. Ano: „Řídím marketing.⏎S lidmi, ne jen s čísly.“
- Nákup: doporučen variabilní font (Roman + Italic). Minimum: Regular, Medium, SemiBold, Bold. Licence: Web + Desktop + App/ePub (e-booky a produkty na prodej). Ceny nejsou ověřené.

### Vedlejší písmo: Geist (schváleno)
- Použití: běžný text, UI, tlačítka, tabulky, popisky.
- Google Fonts, licence OFL (zdarma všude, včetně e-booků a aplikací).
- Text 17 px / 1,6, perex 21 px / 1,5, popisky 13 px. Maximálně ~65 znaků na řádek. Tabulková čísla `font-variant-numeric: tabular-nums`.
- Alternativa, pokud bude potřeba víc tepla: Hanken Grotesk. Další zvažované: General Sans, Satoshi, Switzer, Instrument Sans.

### Žádné nedopalky (platí pro všechny texty)
- Jednopísmenná slova **a, i, k, o, s, u, v, z** (i velká) nesmí stát na konci řádku. Za ně vždy pevná mezera (`&nbsp;`, U+00A0).
- Nedělit číslo a jednotku: `1&nbsp;850&nbsp;Kč`, `30&nbsp;min`, `42&nbsp;%`. Ani tituly a jména (`Ing.&nbsp;Jiří`).
- Web: `p, li { text-wrap: pretty; }`, nadpisy `text-wrap: balance;` + pevné mezery v textu (nebo skript, který je doplní).
- Canva, Figma, Keynote, Google Docs: pevná mezera (Mac Option+mezerník) nebo ruční zalomení.

### Škála
| Úroveň | Písmo | Velikost / řádkování | Váha |
|---|---|---|---|
| Display | Restart Ginger | 112 / 0,95 | 500 |
| H1 | Restart Ginger | 64 / 1,05 | 500 |
| H2 | Restart Ginger | 44 / 1,1 | 500 |
| H3 | Restart Ginger | 28 / 1,2 | 600 |
| Perex | Geist | 21 / 1,5 | 400 |
| Text | Geist | 17 / 1,6 | 400 |
| Popisek (verzálky, +0,08em) | Geist | 13 / 1,4 | 500 |

Fallback: `"Restart Ginger", "Geist", system-ui, sans-serif`. Nepoužívej Playfair Display ani Inter Tight (stará identita).

## 5. Layout a prvky

- Hodně prázdného prostoru. Jedna hlavní myšlenka na obrazovku nebo slide.
- Zaoblení: karty 16 px, velké plochy 20 px, tlačítka 10 px, štítky plně kulaté.
- Tlačítko primární (CTA) = **Rozeta**: žlutá pilulka (Jamabuki `#F8B500`, `border-radius: 999px`, výška 52 px, padding `0 24px 0 12px`, mezera 10 px), **před textem symbol Průniky** 28 px (5 kruhů r=23 ve viewBox 100, středy na kružnici r=17, výplň `currentColor` s krytím 22 %). Text Geist 600 16 px, vždy inkoust `#1A1520` (9,9 : 1). **Bez šipky.** Jen pro hlavní akci, jedna na obrazovku.
  - **Výchozí:** `#F8B500`, kruhy v klidu.
  - **Najetí** (jen myš) a **fokus**: `#E0A300`, každý kruh se posune o 7 px ke středu (lidé se sejdou), 380 ms `cubic-bezier(.2,.8,.2,1)`. Fokus navíc obrys 2 px.
  - **Stisk:** `#C99200`, kruhy se posunou o 15 px (téměř splynou), tlačítko `scale(.97)`, 120 ms.
  - Načítání: kruhy pomalu „dýchají“ k sobě a od sebe (nikdy nerotují). Neaktivní: šedá plocha, kruhy 15 %.
  - Velikosti: sm 42 px (symbol 24), výchozí 52 px (28), lg 60 px (32). Na světlém, tmavém i fialovém podkladu stejné barvy.
  - Kód: `.tz-btn.tz-btn--cta` + symbol `.tz-rose` v `brand/ui-kit.html`. Sekundární: průhledné, rámeček `#E4DEEA`, text inkoust.
- Jamabuki nepoužívej jako barvu textu, ikon ani ploch. Na fialové ploše vynikne nejvíc; na papíru #FAFAF8 má plocha jen 1,7 : 1, proto nikdy na čistě bílé bez dalšího odlišení.

### Prvky identity
- **Symbol Průniky (rozlišovací prvek):** pět průhledných kruhů uspořádaných do kruhu, které se překrývají; v průnicích barva zesílí. Význam: lidé v kruhu, transparentní komunikace (průhlednost), spolupráce (průnik). Geometrie ve viewBox 200×200: 5 kruhů r=46, středy na kružnici r=34 kolem (100,100), první nahoře, krok 72°. Výplň `#745399` s `fill-opacity: .28`; na tmavé nebo fialové ploše `#FFFFFF` s `.22`. Soubory `brand/symbol-pruniky.svg` a `brand/symbol-pruniky-inverzni.svg`. Použití: avatar, favicon, razítko PDF, velký ořezaný motiv přes okraj. Nikdy neotáčet ani neanimovat dokola, neměnit barvu, nevkládat text. Počítá se jako „jedna fialová věc“ na ploše.
- **Edo gradient se zrnem:** radiální přechod jen v tónech edo murasaki (`radial-gradient(120% 90% at 15% 10%, #8A6AAE 0%, #745399 40%, #493460 100%)`) + šum (SVG feTurbulence, baseFrequency .85, krytí ~55 %, blend soft-light) jako papír washi. Světlá varianta: `radial-gradient(100% 80% at 85% 0%, #EDE9F2 0%, #FAFAF8 60%)` + stejné zrno. Pro celoplošné slidy, karusely, hero, obálky. Nikdy jiné barvy ani duhový přechod.
- **Zvýrazňovač:** jedno klíčové slovo v nadpisu podtržené **tahem štětce** `#D8CFE2` (SVG maska: plný začátek, konec rozpadlý do suchých štětin, podélné stopy uvnitř), výška ~0,7 em, přesah 0,16 em do stran, naklonění −1,6° až +0,9°, každý výskyt jiná varianta tahu (8 variant v `brand/ui-unikatni.html`, `--tz-stroke-1…8`). Odkrývá se zleva doprava přes `clip-path`, neroztahuje se. Max. jedno slovo na nadpis. Na fialové ploše místo pruhu bílé slovo. Animace: odkrytí zleva (clip-path) 0,42–0,7 s.
- **Věta po větě (animace):** nadpis se objevuje po větách (každá věta na vlastním řádku): translateY 14 px → 0 + opacity, 0,6 s, cubic-bezier(.2,.8,.2,1), rozestup 140 ms. Bez poskakování a rotací. Respektuj `prefers-reduced-motion`.
- **Jedna fialová věc:** na každé ploše je fialově jen jedna věc (slovo, symbol, odkaz). CTA Jamabuki se nepočítá. Výjimka: plně fialové plochy.
- **Nepoužívat:** fialovou tečku na konci nadpisů, seříznuté rohy („zlom“), vzor rostoucích teček („záhon“), cokoli připomínající načítací kolečko, rovné zaoblené linky a tyčky jako dekorace (místo nich krátký tah štětce).
- Linky 1 px `#E4DEEA`. Žádné stíny kromě jemného zvýraznění při hoveru.
- Bez dekorativních přechodů, bez skleněných efektů, bez stockových ilustrací a ikonových „AI“ motivů.
- Třídy u bloků vkládaných do jiných stránek prefixuj `tz-`.

## 6. Formáty

- **Web:** světlé pozadí `#FAFAF8`, nadpis Ginger 500, jedno slovo fialově nebo se zvýrazňovačem, CTA Jamabuki. Tmavý režim: pozadí `#140E1A`, text `#F3F0F6`, fialová `#BCACCD`.
- **Instagram/LinkedIn karusel (4 : 5):** plná plocha `#745399` nebo `#FAFAF8`, titulek Ginger 600, nahoře štítek série („Nepříjemné pravdy · 1/6“), dole logotyp a šipka.
- **PDF (audity, nabídky):** titulka na `#FAFAF8`, štítek typu dokumentu fialovými verzálkami, titulek Ginger 500, krátký fialový tah štětce (cca 112 × 16 px, stejná maska jako zvýrazňovač, natočení −1,5°), nikdy rovná zaoblená linka, dole logotyp + měsíc a rok.
- **Prezentace:** titulní a předělové slidy fialové, obsahové světlé.

## 7. Fotky

- Skutečné fotky Tomáše (složka `foto/`, série SK-*). Přirozené světlo, teplé barvy, klidné pozadí.
- Ořezy: 4 : 5 (sítě), 3 : 2 (web), 1 : 1 (avatar).
- Žádné stockové fotky lidí, žádné AI generované portréty.

## 8. Tón komunikace

Klíčová slova: láskyplný, respektující, napřímo, jasný, pokorný, autentický, zábavný (ne směšný).

- Názory a zkušenosti, ne definice toho, jak věci jsou.
- Kratší věty. Tečka. Bez dlouhých souvětí.
- S klienty tykání (vykání na začátku je OK).
- Přiznat limity bez omluv. Bez falešné skromnosti i bez nafoukanosti.
- Vlastní fráze: „za každým číslem jsou lidi“, „za málo peněz hodně muziky“, „nepříjemné pravdy“, „nejsme roboti, jsme lidi“, „dávám do spolupráce jasnost“.
- **Nikdy:** synergie, holistický přístup, přidaná hodnota (jako prázdná fráze), revoluční, unikátní řešení, „na míru přesně pro vás“, „Nenechte si ujít!“, „Jednejte hned!“, jména AI nástrojů (ChatGPT, Claude, Gemini) na webu.
- Nevymýšlej fakta, čísla, reference ani ceny. Chybějící údaj označ `[doplnit]`.

Ano: „Nikdo vám nezaručí konkrétní tržby. Já taky ne. Můžu ale zařídit, že budete vědět, kam jdou peníze a proč.“
Ne: „Revoluční holistický přístup přinese vašemu byznysu synergii a garantovaný růst.“

## 9. Web a UI

Kompletní CSS (tokeny + komponenty) je v `brand/ui-kit.html` v `<style>`. Při stavbě webu ho zkopíruj jako základ, nevymýšlej vlastní hodnoty.

### Sémantické tokeny (světlý / tmavý)
Komponenty používají **jen sémantické tokeny**, nikdy HEX. Tmavý režim: `prefers-color-scheme` + ruční přepínač přes `data-theme="light|dark"` na `<html>` (volba uložená v localStorage, výchozí „systém“).

| Token | Světlý | Tmavý | Použití |
|---|---|---|---|
| --tz-bg | #FAFAF8 | #140E1A | pozadí stránky |
| --tz-surface | #FFFFFF | #1E1626 | karty, pole |
| --tz-surface-alt | #F3F0F6 | #251C2F | sekce, boxy, patička |
| --tz-surface-sunken | #EFEBF3 | #0F0A14 | neaktivní prvky |
| --tz-line / --tz-line-strong | #E4DEEA / #CFC6DA | #33283F / #4A3C58 | linky / rámečky polí |
| --tz-text / -2 / -3 | #1A1520 / #554D61 / #857D90 | #F3F0F6 / #C9C0D4 / #9A90A6 | text / běžný / popisky ≥ 13 px |
| --tz-brand / -hover | #745399 / #5D427A | #9D86B7 / #BCACCD | barva značky |
| --tz-text-on-brand | #FFFFFF | #140E1A | text na brand ploše |
| --tz-brand-soft / -soft-text | #EDE9F2 / #493460 | #2E2340 / #D8CFE2 | štítky |
| --tz-link / -visited | #5D427A / #352645 | #BCACCD / #D8CFE2 | odkazy |
| --tz-cta / -hover / -press | #F8B500 / #E0A300 / #C99200 | stejné | CTA, text vždy #1A1520 |
| --tz-focus | #745399 | #BCACCD | fokus |
| --tz-marker | #D8CFE2 | #4A3866 | zvýrazňovač |
| --tz-error (+ -bg) | #B7282E / #FBEDEE | #F08A8E / #3A1A20 | chyba (beni) |
| --tz-success | #1E7A4C / #E9F5EE | #6FCB98 / #163024 | úspěch (tokiwa) |
| --tz-warning | #9A5B00 / #FDF4E1 | #F0B860 / #33260F | varování (kaki) |
| --tz-info | #2D5A8C / #ECF2F9 | #8FB6E8 / #18253A | info (ai) |

Všechny páry text/pozadí splňují WCAG AA v obou režimech.

### Typografie (plynulá, clamp)
display `clamp(48px, 8vw + 8px, 112px)`/0,95 · h1 `clamp(40px, 5vw + 12px, 64px)`/1,05 · h2 `clamp(30px, 3vw + 14px, 44px)`/1,1 · h3 `clamp(22px, 1vw + 16px, 28px)`/1,2 (600) · h4 20/1,25 (600) · lead `clamp(18px, .5vw + 16px, 21px)`/1,5 · body 17/1,6 · small 15 · caption 13. Nadpisy Ginger, ostatní Geist. Kód Geist Mono. Čísla v cenách a tabulkách `tabular-nums`. Odkazy: podtržení 1 px, offset 0,2 em, 40 % krytí, při hoveru plné.

### Layout
- Kontejner max. 1120 px, text max. 680 px. Okraj `clamp(16px, 4vw, 32px)`. Sekce `clamp(64px, 8vw, 128px)`.
- Mezery: 4, 8, 12, 16, 24, 32, 48, 64, 96, 128 px (`--tz-space-1…10`). Jiné hodnoty nepoužívat.
- Body zlomu (mobile-first, `min-width`): 640 tablet, 860 plná navigace, 1120 desktop.
- Zaoblení: 4 / 8 / 10 (tlačítka, pole) / 16 (karty) / 20 (velké plochy) / full (štítky, avatary).
- Stíny skoro nepoužívat: hranice dělá linka. shadow-2 jen hover karty a menu, shadow-3 jen modální okno a toast.

### Komponenty (třídy `tz-`)
- **Tlačítka** `.tz-btn` + `--cta` (Rozeta: Jamabuki pilulka se symbolem Průniky, jedno na obrazovku), `--secondary` (rámeček), `--brand`, `--ghost` (textové), `--icon`; velikosti `--sm` 40, výchozí 48, `--lg` 56 px. Stavy: hover (CTA ztmavne, šipka +3 px), stisk (posun 1 px), fokus (2px obrys, odsazení 3 px), neaktivní (sunken plocha, text-3), načítání (`aria-busy`, změna textu „Odesílám…“ + běžící proužek dole, **nikdy točící se kolečko**).
- **Formuláře**: popisek vždy nad polem (`.tz-label`), nepovinné označit „(nepovinné)“, výška pole 48 px, fokus = brand rámeček + 3px prstenec 25 %, chyba = červený rámeček + text s ikonou pod polem propojený `aria-describedby`. Placeholder není popisek. Checkbox/radio 22 px s 44px klikací plochou, přepínač 44×26.
- **Kontaktní formulář**: jméno, „e-mail nebo telefon“, „Co řešíte? (nepovinné)“, souhlas se zpracováním údajů, CTA „Odeslat“. Po odeslání zelené upozornění „Díky, ozvu se do druhého pracovního dne.“ Žádný kalendář na rezervaci.
- **Karty**: linka, žádný stín; celá karta klikací, hover = zvednutí 2 px + shadow-2. Typy: služba, článek, reference, ceník (`--price`, zvýrazněná `--featured` s brand rámečkem).
- **Reference**: velká citace v Ginger, pod ní avatar (iniciály nebo fotka), jméno, role a firma.
- **Hlavička**: sticky, průhledná s rozmazáním, logo vlevo, navigace vpravo, CTA „Napsat mi“ (sm). Pod 860 px hamburger → menu přes celou šířku s položkami v Ginger 22 px a CTA dole.
- **Patička**: surface-alt, 4 sloupce (značka, služby, obsah, kontakt), spodní lišta s IČO a ochranou údajů.
- **Další**: štítky `.tz-tag` (soft / outline), upozornění `.tz-alert--info|success|warning|error` (barva + ikona + text), FAQ přes `<details>` s ikonou plus, která se otočí na křížek, záložky (`role=tablist`, šipky na klávesnici), modální okno přes `<dialog>`, toast dole uprostřed, drobečková navigace, prázdný stav (symbol Průniky + text + sekundární tlačítko), 404 („Tahle stránka neexistuje.⏎Nebo už ne.“).

### Ikony
**Lucide** (ISC licence), tah **1,5**, kulaté konce, 16 / 20 / 24 px, barva `currentColor`. Ikona doprovází text; samotná jen u známých akcí s `aria-label`. Nepoužívat vyplněné ikony, emoji v UI, „AI jiskřičky“.

### Favicon
Bílé „tz“ v Restart Ginger SemiBold (16 px verze Bold) na `#745399`, zaoblení ~22 %. Sada: favicon.svg, 16, 32, apple-touch 180, PWA 192 a 512, OG obrázek 1200×630. Vyrobit až z licencovaného fontu.

### Pohyb
Délky 150 ms (barvy, hover) / 250 ms (karty, okna, menu) / 600 ms (nadpisy, zvýrazňovač). Křivky `cubic-bezier(.2,.8,.2,1)` pro objevování, `cubic-bezier(.6,0,.2,1)` pro přesuny. Při scrollu: nadpisy sekcí věta po větě (jen jednou), karty a obrázky prolnutí + posun 8 px, text a formuláře bez animace. Žádný parallax, rotace ani poskakování. `prefers-reduced-motion` vše vypne.

### Kurzor: Kapka inkoustu
- Jen pro myš (`@media (hover: hover) and (pointer: fine)`), na dotyku a peru systémový kurzor. Systémový kurzor se skryje (`cursor: none`), nad `input`, `textarea`, `select` a `[contenteditable]` se vrací.
- **Klid:** fialová kapka 12 px (`#745399`, `mix-blend-mode: multiply`).
- **Najetí** na odkaz, tlačítko, `summary`, záložku: kapka se rozlije do nepravidelné průsvitné skvrny `scale(2.2)`, `border-radius: 46% 54% 52% 48% / 55% 45% 55% 45%`, krytí 35 %, 380 ms, `cubic-bezier(.2,.8,.2,1)`.
- **Klik:** od místa se rozběhne tenký kruh (obrys 1,5 px) z `scale(1)` do `scale(4)` a zmizí, 520 ms.
- Na fialové ploše (`.tz-edo` nebo `[data-cursor=light]`) bílá. V tmavém režimu `#BCACCD` bez multiply.
- Sedí přesně pod myší, bez zpoždění a dobíhání. Nikdy nezakryje text odkazu (skvrna je průsvitná). `prefers-reduced-motion`: stavy bez animace.
- Hotový kód: třída `.tz-cursor` a skript v `brand/ui-kit.html`.

### Přístupnost a výkon
- WCAG 2.2 AA, dotykové plochy ≥ 44 px, viditelný fokus, odkaz „Přeskočit na obsah“, `lang="cs"`, alt texty, barva nikdy jediný nositel informace.
- Restart Ginger jako jeden variabilní woff2 (podmnožina latinka + čeština), `preload`, `font-display: swap`. Geist ideálně hostovaný lokálně.
- Obrázky AVIF/WebP, lazy-load mimo první obrazovku, pevné rozměry. Cíl: LCP < 2,5 s, CLS < 0,1, INP < 200 ms.

## 10. CSS tokeny (primitiva)

```css
:root {
  --tz-purple-50:  #F7F5F9;  --tz-purple-100: #EDE9F2;
  --tz-purple-200: #D8CFE2;  --tz-purple-300: #BCACCD;
  --tz-purple-400: #9D86B7;  --tz-purple-500: #745399; /* edo murasaki */
  --tz-purple-600: #5D427A;  --tz-purple-700: #493460;
  --tz-purple-800: #352645;  --tz-purple-900: #21172B;
  --tz-purple-950: #140E1A;

  --tz-paper: #FAFAF8;  --tz-paper-alt: #F3F0F6;  --tz-line: #E4DEEA;
  --tz-muted: #857D90;  --tz-text-2: #554D61;     --tz-ink: #1A1520;
  --tz-cta: #F8B500;    --tz-cta-hover: #E0A300;  /* jamabuki, text vždy ink */

  --tz-font-display: "Restart Ginger", "Geist", system-ui, sans-serif;
  --tz-font-text: "Geist", system-ui, sans-serif;
  --tz-ginger-ff: "ss01" 1, "ss02" 1, "ss03" 1, "ss04" 1, "ss05" 1, "ss06" 1, "ss07" 1, "ss08" 1;
}
/* každý prvek v Restart Ginger */
h1, h2, h3, .tz-logo { font-feature-settings: var(--tz-ginger-ff); }
```

## 11. Otevřená rozhodnutí

- [x] Váha logotypu: Medium 500.
- [x] Vedlejší písmo: Geist.
- [x] Stylistické sady: ss01–ss08 zapnuté všude, ss09 vypnutá.
- [x] CTA barva: Jamabuki #F8B500.
- [x] Prvky: edo gradient se zrnem, zvýrazňovač, animace věta po větě, princip jedna fialová věc.
- [x] Tmavý režim: ano (systém + ruční přepínač).
- [x] Favicon: „tz“ na fialové.
- [x] Ikony: Lucide, tah 1,5.
- [x] Kurzor: Kapka inkoustu.
- [x] CTA tlačítko: Rozeta.
- [ ] Přepis UI podle návrhů v `brand/ui-unikatni.html` (rejstřík, lístek, zvýrazňovač jako stav, sekce bez eyebrow…). Do schválení platí UI kit.
- [ ] Výběr fotek pro web.
- [ ] Favicon a OG obrázek vyrobit po koupi licence.
- [x] Rozlišovací symbol: Průniky. Fialová tečka, zlom, záhon a pravidelný kruh teček zamítnuty.
- [ ] Nákup licence Restart Ginger (balíček a cena). Do té doby font jen jako trial pro interní náhledy, nic nepublikovat.
- [ ] Logotyp v křivkách (SVG/PNG) po koupi licence.

