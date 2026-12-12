# leoness/agent-sdk

Kontrakty medzi platformou Leoness AI a **balíkmi MCP nástrojov**. Balík závisí **iba**
od tohto balíka (a v dev od `leoness/agent-testkit`) — kód core aplikácie nikdy nevidí.
Platforma nemá vlastných agentov ani prompty; balík pridáva nástroje (`#[AsTool]`), ktoré
volá Claude alebo ChatGPT cez MCP v mene prihláseného používateľa.

## Čo tu je

- `Platform\AgentFileAccessInterface` + `Platform\StoredFileHandleInterface` — súbor
  podľa ID, ktoré používateľ dostal z `priprav_nahratie` alebo z odpovede iného nástroja,
  vždy v rozsahu toho, čo smie čítať. Súbory sa v argumentoch nikdy neposielajú.
- `Platform\Entity\PlatformUserInterface` — read-only pohľad na konto a Doctrine cieľ
  pre `targetEntity:` vlastnej entity balíka (platforma ho preloží cez
  `resolve_target_entities`).
- `Confirmation\ConfirmationRequestsInterface` + `Dto\ProposedAction` — akcia, ktorá
  čaká na človeka: nástroj ju opíše (typ, veta so všetkými číslami, payload) a vráti
  číslo potvrdenia a podpísaný odkaz (`Dto\IssuedConfirmation`); stav sa pýta nástrojom
  platformy `stav_potvrdenia`.
- `Confirmation\ConfirmedActionExecutorInterface` + `Dto\ActionOutcome` — vykonávateľ
  jedného typu akcie; platforma ho zavolá po potvrdení, pod identitou toho, kto akciu
  navrhol.
- `Catalogue\CatalogueItemsInterface` — port, cez ktorý platforma zisťuje údaje
  o produktoch; adaptér dodáva balík, ktorý dáta má.
- `Tool\ToolAnswer` — ako nástroj odpovedá modelu (JSON s prítomnými prázdnymi kľúčmi).
- `Tool\ToolRefusedException` — odmietnutie, s ktorým človek niečo urobí (chýba právo,
  súbor nie je jeho, záznam neexistuje). MCP server ho vráti ako výsledok s `isError: true`;
  tú istú triedu používajú nástroje platformy.
- `Prompt\UntrustedData` — ohradenie dát, ktoré platforma nepísala, aby model videl,
  kde začínajú a končia.
- `Dto\FactClaim` + `FactStatus` + `Validation\ClaimRules` — konvencia „hodnota + stav
  + zdroj“ pre údaje, ktoré si model nesmie vymyslieť (zadanie §11).
- `Dto\FileVerdict` — výsledok kontroly vytvoreného súboru.
- `PlatformTools` — názvy nástrojov platformy, na ktoré smie popis nástroja balíka
  odkázať; `Role` — role, ktoré smie balík kontrolovať.
- `Exception\FileUnreadableException`, `Support\CanonicalJson`.

## Pravidlá pre balíky nástrojov

- Type-hintuj výhradne `Leoness\AgentSdk\*`, `Psr\*`, `Symfony\*` — nikdy `App\*`.
- Každý nástroj má `#[IsGrantedTool('TOOL_<NÁZOV>')]` — oprávnenie je `TOOL_` a názov
  nástroja veľkými písmenami. Previerka balíka bez toho balík neprijme.
- Akcia, ktorú model nesmie spraviť sám (hromadný zápis, import), ide cez
  `ConfirmationRequestsInterface`, nie cez vetu v popise nástroja.
- Semver: zmena signatúry interfaceu alebo odobratie enum hodnoty = major;
  nový konštruktorový parameter s defaultom = minor.

## Verzia 4.3

Iba aditívne:

- `Ai\AiTaskInterface` + `Ai\Dto\AiTaskRequest` / `AiTaskResult` / `UntrustedText`, enum
  `Ai\Quality` (`Standard`|`High`) a `Ai\Exception\AiTaskRefusedException` (s
  `AiTaskRefusalReason`) — jediná cesta balíka k AI modelu: jedno volanie so štruktúrovanou
  odpoveďou, bez nástrojov a bez slučky. Balík volí kvalitu, model, rozpočet, záznam behu,
  ohradenie vstupu a validáciu odpovede voči JSON Schema vlastní jadro. Úlohu treba
  deklarovať v `aiTasks` v `leoness-agent.json` (podrobne `docs/ai-ulohy.md`).
- `Platform\SourceTextInterface` + `Platform\Dto\ExtractedText` / `SourceLine` — text
  súboru (msg, pdf, docx, xlsx, csv) ako očíslované riadky, tými istými čítačkami, aké
  používa platforma. `ExtractedText::fromString()` očísluje text (napr. telo e-mailu).
- `Mail\IncomingMessageHandlerInterface` + `Mail\Dto\IncomingMessage` — automatické
  spracovanie prijatej pošty z cronu v schránkach, ktoré správca handleru priradil: fakty
  (vrátane SPF/DKIM/DMARC), telo ako `ExtractedText`, prílohy ako `StoredFileHandleInterface`.
  Neoverenú doménu musí handler odmietnuť sám (podrobne `docs/posta.md`).
- `Platform\FileUploadsInterface` + `Exception\FileRejectedException` — vlastná obrazovka
  balíka uloží nahratý súbor ako súbor platformy (tie isté pravidlá nahrávania ako jadro,
  vlastník je prihlásený človek) a dostane `StoredFileHandleInterface`, ktorý čítajú aj
  `SourceTextInterface` a súborový voter.

## Verzia 4.1

Pribudli `Tool\ToolRefusedException`, `Platform\FileDeliveryInterface` (súbor, ktorý nástroj
vyrobil, ako `StoredFile` s podpísaným odkazom) a `Platform\ModelTimeInterface` (čas pre model
v ISO 8601 s posunom `Europe/Bratislava`). SDK kvôli výnimke závisí od `symfony/ai-agent`.

## Verzia 4.0

Z SDK zmizli agentové kontrakty — agent, manifest, výstupná schéma, dátové zdroje,
behy, fronta, register agentov a `HumanConfirmationInterface`;
`AgentFileAccessInterface` stratil `findRunOutput()` a `findRunInput()`. Pribudol
kontrakt potvrdenia akcie (`Confirmation\*`). Administračné kontrakty (menu, odkazy do
EasyAdminu) sú ďalej v `leoness/agent-sdk-admin`.
