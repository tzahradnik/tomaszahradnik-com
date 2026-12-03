# Brand manuál – Tomáš Zahradník (pro LLM)

Verze 1.0 finální · 2026-12-03 · Stav: **finální, schváleno 2026-12-03**. Při rozporu platí tento soubor a `ui-kit.html`. Zbývající otevřené body viz kap. 11.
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
- Váha: **Medium (500)**, schváleno. Jiné váhy se nepoužívají (licence jen na Medium).
- Vždy se zapnutými alternativními znaky ss02–ss08 (i v logu). ss01 (jednopatrové „ɑ“) a ss09 nikdy, „a“ je vždy klasické dvoupatrové.
- Prostrkání (letter-spacing): `-0.03em`. Vždy jako „Tomáš Zahradník“ (velké první písmeno, zbytek malými), nikdy verzálkami ani kurzívou.
- Monogram pro avatar a favicon: **„tz“** malými, Restart Ginger Medium, letter-spacing `-0.06em`.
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
| tz-bg | #FAFAF8 | pozadí stránek a dokumentů |
| tz-surface-alt | #F3F0F6 | jemné plochy, kód |
| tz-line | #E4DEEA | linky, rámečky |
| tz-text-3 | #857D90 | placeholder, neaktivní (3,9 : 1, ne pro text) |
| tz-text-2 | #554D61 | běžný text, perex |
| tz-text | #1A1520 | nadpisy, text, logo |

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
- **Jeden řez: Restart Ginger Medium 500** (úspora licence). Všechny nadpisy, logo, monogram i titulky jen v Medium; hierarchii dělá velikost, ne váha. Žádná kurzíva ani jiné váhy.
- Výchozí nastavení: weight 500 všude, letter-spacing `-0.03em` (display až `-0.04em`), line-height 0,95–1,1.
- Zvýraznění slova v nadpisu: jen zvýrazňovač (tah štětce). Nikdy barvou, kurzívou ani tučnější váhou.
- **Všude, kde je Restart Ginger, zapni stylistické sady ss02–ss08** (ss02 f, ss03 g, ss04 l, ss05 t, ss06 u, ss07 číslice 4, ss08 &). **ss01 (jednopatrové „ɑ“) nikdy:** plete se s „o“ a „d“, nevyvážená čárka v „á“, ve jméně jsou tři „a“. Ginger se používá jen od cca 22 px (display), proto alternativní tvary nevadí čitelnosti. **ss09 (ozdobné tečky) nikdy nezapínej.** CSS: `font-feature-settings: var(--tz-ginger-ff)`. Figma/Keynote: OpenType → Stylistic sets 2–8.
- **Každá věta na nový řádek.** V nadpisech, titulcích a citátech v Ginger začíná každá nová věta na novém řádku (`<br>` nebo blokový `<span>`). Nikdy nenech začátek věty viset na konci řádku za tečkou předchozí věty. Ano: „Řídím marketing.⏎S lidmi, ne jen s čísly.“
- Nákup: jeden styl **Medium** (Individual styles, cca 75 EUR za styl bez DPH) s licencí Desktop 1 uživatel + Logo (+10 %) + Webfont. App/ePub dokoupit, až bude placený e-book. Ověř, že statický řez obsahuje stylistické sady ss02–ss08.

### Vedlejší písmo: Geist (schváleno)
- Použití: běžný text, UI, tlačítka, tabulky, popisky.
- Google Fonts, licence OFL (zdarma všude, včetně e-booků a aplikací).
- Text 17 px / 1,6, perex 21 px / 1,5, popisky 13 px. Maximálně ~65 znaků na řádek. Tabulková čísla `font-variant-numeric: tabular-nums`.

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
| H3 | Restart Ginger | 28 / 1,2 | 500 |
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
  - Kód: `.tz-cta` (+ `--sm`, `--lg`) a symbol `.tz-rose` v `brand/ui-kit.html`.
- **Sekundární akce nejsou tlačítka**, ale text se zvýrazňovačem (`.tz-action > span`): Geist 500 16 px, min. výška 44 px. **Výchozí:** tenký tah štětce pod slovem (0,28 em, `--tz-marker`). **Najetí a fokus:** tah zesílí na 1 em přes spodní půlku slova (180 ms). **Stisk:** tah ztmavne na `--tz-marker-3` (#BCACCD / tmavý #735E92) + `scale(.97)`. **Neaktivní:** žádný tah, text `--tz-text-3` s krytím 60 %, kurzor not-allowed. Nikdy obdélník s rámečkem, nikdy šipka.
- Jamabuki nepoužívej jako barvu textu, ikon ani ploch. Na fialové ploše vynikne nejvíc; na papíru #FAFAF8 má plocha jen 1,7 : 1, proto nikdy na čistě bílé bez dalšího odlišení.

### Prvky identity
- **Symbol Průniky (rozlišovací prvek):** pět průhledných kruhů uspořádaných do kruhu, které se překrývají; v průnicích barva zesílí. Význam: lidé v kruhu, transparentní komunikace (průhlednost), spolupráce (průnik). Geometrie ve viewBox 200×200: 5 kruhů r=46, středy na kružnici r=34 kolem (100,100), první nahoře, krok 72°. Výplň `#745399` s `fill-opacity: .28`; na tmavé nebo fialové ploše `#FFFFFF` s `.22`. Soubory `brand/symbol-pruniky.svg` a `brand/symbol-pruniky-inverzni.svg`. Použití: avatar, favicon, razítko PDF, velký ořezaný motiv přes okraj. Nikdy neotáčet ani neanimovat dokola, neměnit barvu. Jediný povolený obsah je japonský znak (viz Japonské prvky). Počítá se jako „jedna fialová věc“ na ploše.
- **Edo gradient se zrnem:** radiální přechod jen v tónech edo murasaki (`radial-gradient(120% 90% at 15% 10%, #8A6AAE 0%, #745399 40%, #493460 100%)`) + šum (SVG feTurbulence, baseFrequency .85, krytí ~55 %, blend soft-light) jako papír washi. Světlá varianta: `radial-gradient(100% 80% at 85% 0%, #EDE9F2 0%, #FAFAF8 60%)` + stejné zrno. Pro celoplošné slidy, karusely, hero, obálky. Nikdy jiné barvy ani duhový přechod.
- **Zvýrazňovač:** jedno klíčové slovo v nadpisu podtržené **tahem štětce** `#D8CFE2` (SVG maska: plný začátek, konec rozpadlý do suchých štětin, podélné stopy uvnitř), výška ~0,7 em, přesah 0,16 em do stran, naklonění −1,6° až +0,9°, každý výskyt jiná varianta tahu (8 variant v `brand/ui-unikatni.html`, `--tz-stroke-1…8`). Odkrývá se zleva doprava přes `clip-path`, neroztahuje se. Max. jedno slovo na nadpis. Na fialové ploše místo pruhu bílé slovo. Animace: odkrytí zleva (clip-path) 0,42–0,7 s.
- **Věta po větě (animace):** nadpis se objevuje po větách (každá věta na vlastním řádku): translateY 14 px → 0 + opacity, 0,6 s, cubic-bezier(.2,.8,.2,1), rozestup 140 ms. Bez poskakování a rotací. Respektuj `prefers-reduced-motion`.
- **Jedna fialová věc:** na každé ploše je fialově jen jedna věc (slovo, symbol, odkaz). CTA Jamabuki se nepočítá. Výjimka: plně fialové plochy.
- **Nepoužívat:** fialovou tečku na konci nadpisů, seříznuté rohy („zlom“), vzor rostoucích teček („záhon“), cokoli připomínající načítací kolečko, rovné zaoblené linky a tyčky jako dekorace (místo nich krátký tah štětce).
- **Japonské prvky (návrhy a kód: `brand/navrhy-japonsko.html`):**
  - *Znak v Průnicích:* uprostřed symbolu bílý znak štětcovým písmem Yuji Syuku (Google Fonts, OFL), velikost 46 ve viewBox 200, `fill #FFFFFF`. Pod 32 px symbol bez znaku. Výchozí znak značky 縁 (en).
  - *Znak podle stránky (easter egg):* každá stránka má vlastní znak; po najetí nebo kliknutí vysvětlivka (znak, čtení, význam, přísloví). `<button>` s `aria-describedby`, tooltip `role="tooltip"`, Esc zavře. Mapa: Úvod 縁 en · O mně 間 ma · UX audit 見 mi · Strategie 道 michi · Výkonnostní marketing 積 tsumu · Vedení týmu 和 wa · Případové studie 起 oki · Kontakt 結 musubi. Nová stránka = nový znak, který k obsahu sedí.
  - *Přísloví na každé stránce a v každém podkladu:* vždy japonsky + výslovnost + český překlad. Umístění podle formátu: web a PDF nad patičkou / na poslední straně (štětcové japonské, Ginger překlad); karusel, newsletter a podpis jako pečeť (překlad hlavní, japonsky drobně se znakem); svisle u nadpisu jen výjimečně na předělech. Seznam: 一期一会 Ichi-go ichi-e (úvod), 百聞は一見に如かず Hyakubun wa ikken ni shikazu (audit), 急がば回れ Isogaba maware (strategie), 塵も積もれば山となる Chiri mo tsumoreba yama to naru (výkon, newsletter), 三人寄れば文殊の知恵 Sannin yoreba Monju no chie (tým), 七転び八起き Nana korobi ya oki (případovky).
  - *Fotky:* `foto/2026/tz-1, 3, 4, 6.jpg` (tz-2 a tz-5 nepoužívat). Úprava **Fialový tón** (jediná schválená): `img { filter: grayscale(1) brightness(1.25) contrast(1.05) }` + vrstva `#745399`, `mix-blend-mode: color`, krytí .55. Bez textury papíru. V e-mailovém podpisu fotka bez filtru (`tz-podpis.jpg`).
- Linky 1 px `#E4DEEA`. Žádné stíny kromě jemného zvýraznění při hoveru.
- Bez dekorativních přechodů, bez skleněných efektů, bez stockových ilustrací a ikonových „AI“ motivů.
- Třídy u bloků vkládaných do jiných stránek prefixuj `tz-`.

## 6. Formáty

- **Web (úvod stránky):** dvousloupcově: vlevo nadpis v Ginger (každá věta na řádek, jedno slovo se zvýrazňovačem, nikdy obarvené slovo), perex, CTA Rozeta + sekundární akce; vpravo skutečná fotka (plocha, zaoblení 16 px, ořez 4 : 5) s popiskem a světlým symbolem Průniky přes okraj. Hlavička: logo + navigace se zvýrazňovačem u aktivní položky. Bez štítku nad nadpisem. Tmavý režim: pozadí `#140E1A`, text `#F3F0F6`, fialová `#BCACCD`.
- **Instagram/LinkedIn karusel (4 : 5):** edo gradient se zrnem (nebo `#FAFAF8`), nahoře vlevo název série Geist 600 (bez verzálek, bez „·“), vpravo pořadí `1/6` tabulkovými číslicemi, titulek Ginger 500 (věta na řádek), dole logotyp a malý symbol Průniky (bílá 22 %). Žádné šipky.
- **PDF (audity, nabídky):** titulka na `#FAFAF8`, typ dokumentu Geist 600 15 px fialově (bez verzálek), titulek Ginger 500, krátký fialový tah štětce (cca 112 × 16 px, stejná maska jako zvýrazňovač, natočení −1,5°), nikdy rovná zaoblená linka; v rohu velký ořezaný symbol Průniky s krytím 10 %, dole logotyp a měsíc a rok, dole logotyp + měsíc a rok.
- **Prezentace:** titulní a předělové slidy fialové, obsahové světlé.
- **Newsletter (písmo):** webová písma umí jen Apple Mail/iOS, Gmail a Outlook Windows ne, vždy počítej se záložním písmem.
  - Nadpisy: Geist 700, 26–30 px / 1,2, stack `Geist, Helvetica, Arial, sans-serif`. Restart Ginger jen v logotypu v hlavičce jako PNG (2×, alt), až z licence. Nadpis jako obrázek nikdy.
  - Text: Geist 400 (Google Fonts `<link>`), stack `Geist, -apple-system, "Segoe UI", Helvetica, Arial, sans-serif`, 16–17 px / 1,55, šířka max. 600 px, vlevo, odkazy podtržené.
  - CTA: tabulkové HTML tlačítko, `#F8B500`, text `#1A1520`, Geist 600 16 px, výška 48 px. Rozeta jen PNG (SVG Gmail neumí). Logo PNG ve světlé i tmavé verzi.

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
display `clamp(48px, 8vw + 8px, 112px)`/0,95 · h1 `clamp(40px, 5vw + 12px, 64px)`/1,05 · h2 `clamp(30px, 3vw + 14px, 44px)`/1,1 · h3 `clamp(22px, 1vw + 16px, 28px)`/1,2 (500) · h4 20/1,25 (Geist 600) · lead `clamp(18px, .5vw + 16px, 21px)`/1,5 · body 17/1,6 · small 15 · caption 13. Nadpisy Ginger, ostatní Geist. Kód Geist Mono. Čísla v cenách a tabulkách `tabular-nums`. Odkazy: podtržení 1 px, offset 0,2 em, 40 % krytí, při hoveru plné.

### Layout
- Kontejner max. 1120 px, text max. 680 px. Okraj `clamp(16px, 4vw, 32px)`. Sekce `clamp(64px, 8vw, 128px)`.
- Mezery: 4, 8, 12, 16, 24, 32, 48, 64, 96, 128 px (`--tz-space-1…10`). Jiné hodnoty nepoužívat.
- Body zlomu (mobile-first, `min-width`): 640 tablet, 860 plná navigace, 1120 desktop.
- Zaoblení: 4 / 8 / 10 (tlačítka, pole) / 16 (karty) / 20 (velké plochy) / full (štítky, avatary).
- Stíny skoro nepoužívat: hranice dělá linka. shadow-2 jen hover karty a menu, shadow-3 jen modální okno a toast.

### Bloky (ohraničení obsahu)
Jen tři typy. Nevnořovat plochu do plochy, nekombinovat rámeček s tónovaným pozadím, žádné stíny ani boční proužky (`border-left`).
1. **Linkový blok `.tz-block`** (nejčastější): bez pozadí a rámečku, nahoře linka 2 px `--tz-text`, `padding-top: 16px`, nadpis Geist 600 17 px, text `--tz-text-2` 16 px. Pro skupiny 2–4 krátkých informací (pro koho, výhody, hodnoty, pravidla, pro/proti). Varianty: `--ok` (linka `--tz-success`, příklad „ano“), `--no` (linka `--tz-error`, „ne“), `--soft` (linka 1 px `--tz-line-strong`, doplňky). Mřížka bloků: mezera 32 × 28 px.
2. **Plocha `.tz-panel`**: pozadí `--tz-surface`, linka 1 px `--tz-line` (inset), zaoblení 16 px (velká `--lg` 20 px), odsazení 20–32 px. Jen pro samostatný objekt: formulář, modální okno, lístek, náhled komponenty, ukázka, dlaždice loga.
3. **Poznámka `.tz-callout`**: pozadí `--tz-surface-alt`, bez rámečku, zaoblení 10 px, odsazení 14 × 18 px, text 15 px, vlevo dvojice kruhů v `--tz-brand`. Pro upozornění nebo tip uprostřed textu („Věděli jste?“), nejvýš jedna na sekci.
Výpisy (služby, články, reference) nejsou bloky, ale rejstřík.

### Přechody mezi sekcemi (ukázky `brand/prechody.html`)
Sekce se nikdy neanimují celé. Pohyb je nejvýš na jednom detailu přechodu a proběhne jen jednou (při ~90 % viditelnosti), `prefers-reduced-motion` ho vypne.
- **Základ (A nebo F):** sekce se střídají v pozadí `--tz-bg` a `--tz-surface-alt`. A = rovná hrana. F = jemně nerovná „natřená“ hrana (SVG maska, výška 14 px, všude stejný tvar). Nikdy dvě tónované sekce za sebou; sekce s rejstříkem nebo lístkem vždy na `--tz-bg`.
- **D · Okraj papíru:** vždy při přechodu do edo gradientu (CTA blok, patička) a nikde jinde. Fialová plocha začíná nerovným okrajem jako papír washi (SVG maska, výška ~48 px, přesah 22 px do předchozí sekce).
- **G · Nit:** jen u skutečných posloupností (proces spolupráce, kroky auditu). Svislý tah štětce `--tz-purple-300` vede z jedné sekce do druhé, jednou se namaluje shora dolů (1,3 s). Tam je dovolené i číslování kroků.
- **I · Přetékající obsah:** u referencí a výsledků. Jeden prvek (číslo, citace, fotka) jako plocha (`.tz-panel`) přesahuje 64 px přes hranu do další sekce. Jen jeden na přechod, bez pohybu.
- **Jeden výrazný moment na stránku, nejvýš jeden z:** **B · Tah štětce přes hranu** (široký tah zvýrazňovače napůl v každé sekci, jednou se namaluje, např. přístup → výsledky), nebo **C · Průnik na hraně** (velký symbol Průniky s krytím 14 % přes hranu, statický, typicky hero → první sekce).
- **H · Šev z kruhů:** drobný doplněk mezi párovými sekcemi (problém a řešení): dvojice kruhů uprostřed hrany, při zobrazení se sejdou. Ne na každé hraně.
- **E · Věta jako most:** pravidlo pro texty v příběhových sekcích. Sekce končí větou v Ginger (s dvojicí kruhů, která se sejde), další sekce začíná odpovědí.
- **Nepoužívat:** J · vykukující obří nadpis, celoplošné animace sekcí, parallax, opony, morfující vlny.

### Komponenty (třídy `tz-`, kód v `brand/ui-kit.html`)
Pravidlo: jediný prvek s plochou je CTA Rozeta. Všechno ostatní stojí na typografii, linkách, zvýrazňovači a dvojici kruhů z Průniků. Karty s rámečkem jen pro formulář a modální okno.
- **Zvýrazňovač `.tz-mk`** je jediný jazyk interakce: hover, aktivní položka menu (`aria-current`), aktivní záložka (`aria-selected`), fokus. Tah se maluje zleva přes `clip-path` (420 ms, `cubic-bezier(.55,.1,.3,1)`), každý výskyt jiná z 8 variant (`--tz-stroke-1…8`, výběr podle hash textu) a jiné natočení.
- **Odkazy v textu** (`.tz-prose a`, `a.tz-link`): bez podtržení, tenký tah 0,28 em pod slovem, při najetí zesílí na 0,72 em.
- **Formuláře** (podle NN/g a Baymard Institute):
  - Co nejméně polí, jeden sloupec. Kontaktní formulář: jméno, volba „Jak se vám mám ozvat? E-mailem / Telefonem“ (zobrazí jen příslušné pole), „Co řešíte? (nepovinné)“, „Roční obrat e-shopu (nepovinné)“ jako přepínače.
  - Pole s viditelnou hranicí ze všech stran: rámeček 1,5 px `--tz-line-strong`, zaoblení 10 px, výška 52 px, pozadí `--tz-surface`. Fokus: rámeček `--tz-brand` + prstenec 3 px (22 %). Chyba: rámeček 2 px `--tz-error`. Neaktivní: přerušovaný rámeček, sunken pozadí.
  - Popisek (Geist 600 16 px) vždy nad polem. **Žádný placeholder** místo popisku ani jako vzor. Nápověda (15 px) mezi popiskem a polem, je vidět pořád.
  - Nepovinná pole „(nepovinné)“, v úvodu formuláře věta, že ostatní jsou povinná. Šířka pole podle očekávané odpovědi.
  - Do 5 možností přepínače (radio) pod sebou, celý řádek klikací (44 px). Rozbalovací seznam až od cca 7 možností.
  - Správný `type`, `inputmode`, `autocomplete`; e-mail `spellcheck="false"`.
  - Kontrola po opuštění pole nebo po odeslání, ne během psaní; po opravě se chyba hned schová. Chybová hláška pod polem říká, co je špatně a jak to opravit („E-mail má tvar jmeno@firma.cz.“), propojená `aria-describedby`.
  - Po odeslání s chybami **souhrn chyb** nahoře formuláře (rámeček 2 px `--tz-error`, počet polí, odkazy na pole), dostane fokus. Vyplněné údaje se nikdy nemažou.
  - Tlačítko říká, co se stane: „Odeslat zprávu“. Pod ním co bude dál a jak naložím s údaji: „Ozvu se do druhého pracovního dne. Údaje použiju jen k odpovědi…“. Žádný souhlasový checkbox (právní základ si ověř).
  - Po odeslání potvrzení s tím, kam se ozvu („Zpráva odešla. Ozvu se do druhého pracovního dne na jan@firma.cz.“).
- **Volby** (checkbox, radio): standardní tvary, které uživatel zná (radio kruh s tečkou, checkbox čtverec 6 px se zaškrtnutím) v barvě `--tz-brand`. Rozpoznatelnost má přednost před originalitou.
- **Stavové hlášky `.tz-status`** (úspěch, info, varování, chyba, načítání): dvojice průsvitných kruhů v barvě stavu + text, bez barevné dlaždice. Načítání = kruhy se pomalu přibližují a vzdalují, nikdy nerotují.
- **Rejstřík `.tz-index`** místo karet pro služby, články, reference: název v Ginger (26–40 px), popis, vpravo údaj (cena, datum, počet). Linky mezi položkami. Najetí = zvýrazňovač pod názvem, nic se nezvedá.
- **Lístek `.tz-listek`** místo ceníku v dlaždicích: plocha (zaoblení 16 px, linka 1 px) se zrnem papíru, „položka · tečky · cena“ (tabulkové číslice), pod položkou jedna věta, dole úvodní hovor zdarma + CTA. Nikdy „Nejčastější“, nikdy odškrtávací seznamy.
- **Čísla `.tz-nums`**: velké číslice v Ginger nad linkou 2 px, popisek pod nimi. Jen ověřená čísla.
- **Reference `.tz-quote`**: citace v Ginger 26–40 px nad linkou 2 px, pod ní jméno (600) a role/firma. Bez boxu.
- **Štítky `.tz-tags`**: obyčejný text 14 px s malou fialovou tečkou, žádné pilulky.
- **FAQ `.tz-faq`**: otázka v Ginger 21–28 px, vpravo dvojice kruhů, které se při otevření sejdou. Linky mezi otázkami.
- **Záložky**: text, aktivní = zvýrazňovač (žádné podtržení, žádné dlaždice). Šipky na klávesnici.
- **Hlavička**: plné pozadí `--tz-bg` (bez rozmazání), linka až po odscrollování, při scrollu dolů se schová, nahoru ukáže. Logo vlevo, navigace se zvýrazňovačem, CTA sm. Pod 860 px menu přes celou šířku s položkami v Ginger 30 px.
- **Patička** = poslední věta: edo gradient se zrnem, „Za každým číslem jsou lidi.“ v Ginger 40–80 px, pod tím CTA a kontakty jako text, dole drobný řádek (Rosice, IČO, ochrana údajů). Žádné sloupce odkazů.
- **Modální okno** `<dialog>`: zaoblení 20 px, akce = sekundární text + CTA. **Oznámení**: tmavá pilulka dole uprostřed s dvojicí kruhů v Jamabuki.
- **Prázdný stav**: symbol Průniky 72 px, věta v Ginger, sekundární akce. **404**: „404“ v Ginger fialově, „Tahle stránka neexistuje.⏎Nebo už ne.“, CTA + sekundární akce.
- **V UI nepoužívat**: tlačítka s rámečkem, karty se stínem pro výpisy, zvedání karet, ceník v dlaždicích, pilulkové štítky, barevné dlaždice upozornění, verzálkové štítky a čísla 01/02 nad nadpisy, řetězce „A · B · C“, šipky za tlačítky, točící kolečka, glass hlavičku, animaci každé sekce.

### Ikony
**Phosphor Duotone** (MIT, `@phosphor-icons/web`). Linka v `currentColor`, druhá průsvitná vrstva v `--tz-brand` s krytím 32 % (dvě překrývající se vrstvy = Průnik). V CTA a na edo gradientu je druhá vrstva v barvě textu s krytím 22 %. Velikosti 16 / 22 / 28 px. Ikona doprovází text, samostatně jen u známých akcí (menu, hledat, zavřít) s `aria-label`. CTA Rozeta ikonu nemá. Pro web stáhnout jen použité ikony jako SVG. Lucide, emoji v UI a „AI jiskřičky“ nepoužívat. Fialová plocha ikon se počítá do pravidla „jedna fialová věc“; v seznamech s mnoha ikonami ji ztlumit na 20 %.

### Favicon
Bílé „tz“ v Restart Ginger Medium (16 px verze s mírným tahem obrysu v SVG) na `#745399`, zaoblení ~22 %. Sada: favicon.svg, 16, 32, apple-touch 180, PWA 192 a 512, OG obrázek 1200×630. Vyrobit až z licencovaného fontu.

### Pohyb
Tokeny: `--tz-dur-press` 120 ms (stisk), `--tz-dur-fast` 180 ms (barvy, odkazy), `--tz-dur-base` 380 ms (Rozeta, kruhy, okna), `--tz-dur-slow` 600 ms (nadpisy v hero). Křivky: `--tz-ease-out` `cubic-bezier(.23,1,.32,1)` pro vstupy a interakce, `--tz-ease-in-out` `cubic-bezier(.77,0,.175,1)` pro pohyb na obrazovce, `--tz-ease-paint` `cubic-bezier(.55,.1,.3,1)` pro tah štětce. Stisk vždy `scale(.97)`. Animace věta po větě jen v hero; sekce se při scrollu neanimují. Hover posuny jen pro `(hover: hover) and (pointer: fine)`. Žádný parallax, rotace ani poskakování. `prefers-reduced-motion` vše vypne.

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

  --tz-bg: #FAFAF8;     --tz-surface-alt: #F3F0F6; --tz-line: #E4DEEA;
  --tz-text-3: #857D90; --tz-text-2: #554D61;      --tz-text: #1A1520;
  --tz-cta: #F8B500;    --tz-cta-hover: #E0A300;  /* jamabuki, text vždy ink */

  --tz-font-display: "Restart Ginger", "Geist", system-ui, sans-serif;
  --tz-font-text: "Geist", system-ui, sans-serif;
  --tz-ginger-ff: "ss02" 1, "ss03" 1, "ss04" 1, "ss05" 1, "ss06" 1, "ss07" 1, "ss08" 1;
}
/* každý prvek v Restart Ginger */
h1, h2, h3, .tz-logo { font-feature-settings: var(--tz-ginger-ff); }
```

## 11. Otevřená rozhodnutí

- [x] Váha logotypu: Medium 500.
- [x] Vedlejší písmo: Geist.
- [x] Stylistické sady: ss02–ss08 zapnuté všude, ss01 a ss09 vypnuté.
- [x] CTA barva: Jamabuki #F8B500.
- [x] Prvky: edo gradient se zrnem, zvýrazňovač, animace věta po větě, princip jedna fialová věc.
- [x] Tmavý režim: ano (systém + ruční přepínač).
- [x] Favicon: „tz“ na fialové.

- [x] Kurzor: Kapka inkoustu.
- [x] CTA tlačítko: Rozeta.
- [x] UI: platí `brand/ui-kit.html` v1.0. Soubory `ui-unikatni.html`, `kurzory.html`, `ikony.html`, `prechody.html`, `navrhy-prvky.html` jsou archiv rozhodování, ne zdroj pravdy.
- [x] Sada ikon: Phosphor Duotone.
- [x] Znak v Průnicích: vykreslený štětcem (Yuji Syuku, OFL). Návrhy `brand/navrhy-japonsko.html`.
- [x] Znaky: podle stránky jako easter egg, výchozí 縁. Ověření rodilým mluvčím není potřeba.
- [x] Přísloví: kombinovat podle formátu, seznam schválen.
- [x] E-mailový podpis: varianta B s fotkou `foto/2026/tz-podpis.jpg`, telefon +420 774 587 771.
- [x] Fotky: `foto/2026/`, filtr Fialový tón.
- [x] Písmo: jen Restart Ginger Medium (jeden řez).
- [ ] Favicon a OG obrázek vyrobit po koupi licence.
- [x] Rozlišovací symbol: Průniky. Fialová tečka, zlom, záhon a pravidelný kruh teček zamítnuty.
- [ ] Nákup licence Restart Ginger (balíček a cena). Do té doby font jen jako trial pro interní náhledy, nic nepublikovat.
- [ ] Logotyp v křivkách (SVG/PNG) po koupi licence.

