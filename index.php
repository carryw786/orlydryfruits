<?php
require __DIR__.'/config.php';
$page = $_GET['page'] ?? 'home';
$allowed = ['home','shop','product','cart','checkout','about','contact','privacy','terms','impressum','shipping','order-success'];
if (!in_array($page, $allowed, true)) $page = 'home';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action = $_POST['action'] ?? '';
  if ($action==='add' && isset($products[$_POST['id'] ?? ''])) {
    $id=$_POST['id']; $qty=max(1,min(20,(int)($_POST['qty'] ?? 1)));
    $_SESSION['cart'][$id]=min(99,(int)($_SESSION['cart'][$id] ?? 0)+$qty);
    $_SESSION['flash']='Produkt wurde zum Warenkorb hinzugefügt.';
    redirect('index.php?page=shop');
  }
  if ($action==='update') {
    foreach (($_POST['qty'] ?? []) as $id=>$qty) {
      if (isset($products[$id])) { $n=max(0,min(99,(int)$qty)); if($n===0) unset($_SESSION['cart'][$id]); else $_SESSION['cart'][$id]=$n; }
    }
    redirect('index.php?page=cart');
  }
  if ($action==='checkout') {
    $items=cart_items($products); $total=cart_total($items);
    $name=trim($_POST['name'] ?? ''); $email=trim($_POST['email'] ?? '');
    $street=trim($_POST['street'] ?? ''); $zip=trim($_POST['zip'] ?? ''); $city=trim($_POST['city'] ?? '');
    $country=trim($_POST['country'] ?? 'Schweiz'); $phone=trim($_POST['phone'] ?? ''); $notes=trim($_POST['notes'] ?? '');
    $consent=isset($_POST['consent']);
    $errors=[];
    if (!$items) $errors[]='Ihr Warenkorb ist leer.';
    if ($name==='') $errors[]='Bitte geben Sie Ihren Namen ein.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Bitte geben Sie eine gültige E-Mail-Adresse ein.';
    if ($street==='' || $zip==='' || $city==='') $errors[]='Bitte vervollständigen Sie Ihre Lieferadresse.';
    if (!$consent) $errors[]='Bitte bestätigen Sie die Kenntnisnahme der Datenschutzinformationen.';
    if (!$errors) {
      $dir=__DIR__.'/storage';
      if (!is_dir($dir)) mkdir($dir,0750,true);
      $orderId='ORLY-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
      $order=['order_id'=>$orderId,'created_at'=>date(DATE_ATOM),'customer'=>compact('name','email','street','zip','city','country','phone','notes'),'items'=>$items,'total'=>$total,'currency'=>'CHF','status'=>'Anfrage eingegangen'];
      $path=$dir.'/orders.json';
      $existing=[];
      if (is_file($path)) { $decoded=json_decode((string)file_get_contents($path),true); if(is_array($decoded)) $existing=$decoded; }
      $existing[]=$order;
      file_put_contents($path,json_encode($existing,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),LOCK_EX);
      $_SESSION['last_order']=$order; $_SESSION['cart']=[];
      redirect('index.php?page=order-success');
    }
  }
}

$items=cart_items($products); $total=cart_total($items);
$flash=$_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
$selected=$products[$_GET['id'] ?? ''] ?? null;
function nav_active(string $p,string $page): string { return $p===$page?'active':''; }
?>
<!doctype html>
<html lang="de-CH">
<head>
  <!-- Web-Stat tracking code -->
<script async src="https://app.ardalio.com/wts7.js" data-wts-alias="2233123" data-wts-db="4"></script>
<!-- End Web-Stat tracking code -->
  <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NP7MQFMT"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h(match($page){'shop'=>'Shop','about'=>'Über uns','contact'=>'Kontakt','cart'=>'Warenkorb','checkout'=>'Bestellung','privacy'=>'Datenschutz','terms'=>'AGB','impressum'=>'Impressum','shipping'=>'Lieferung & Rückgabe',default=>'Nüsse & Trockenfrüchte'}) ?> | Orly Dry Fruits</title>
<meta name="description" content="Entdecken Sie Nüsse und Trockenfrüchte bei Orly Dry Fruits. Schweizer Preise in CHF und kostenlose Lieferung innerhalb der Schweiz.">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="topline">Kostenlose Lieferung in der ganzen Schweiz <span>•</span> Preise in CHF</div>
<header class="header">
  <a class="brand" href="index.php"><span class="brand-mark">O</span><span>ORLY <small>DRY FRUITS</small></span></a>
  <button class="menu-toggle" aria-label="Menü öffnen" onclick="document.body.classList.toggle('menu-open')">☰</button>
  <nav>
    <a class="<?=nav_active('home',$page)?>" href="index.php">Startseite</a>
    <a class="<?=nav_active('shop',$page)?>" href="index.php?page=shop">Shop</a>
    <a class="<?=nav_active('about',$page)?>" href="index.php?page=about">Über uns</a>
    <a class="<?=nav_active('contact',$page)?>" href="index.php?page=contact">Kontakt</a>
  </nav>
  <a class="cart-link" href="index.php?page=cart">Warenkorb <b><?=cart_count()?></b></a>
</header>
<main>
<?php if($flash): ?><div class="notice"><?=h($flash)?></div><?php endif; ?>
<?php if(!empty($errors)): ?><div class="notice error"><?php foreach($errors as $e): ?><p><?=h($e)?></p><?php endforeach; ?></div><?php endif; ?>

<?php if($page==='home'): ?>
<section class="hero">
 <div class="hero-copy">
  <span class="eyebrow">NATÜRLICH GENIESSEN</span>
  <h1>Kleine Snacks.<br><em>Grosser Genuss.</em></h1>
  <p>Entdecken Sie unsere Auswahl an Nüssen und Trockenfrüchten für genussvolle Momente – zu Hause, unterwegs und zum Teilen.</p>
  <a class="btn" href="index.php?page=shop">Zum Sortiment <span>→</span></a>
  <div class="hero-points"><span>✓ Preise in CHF</span><span>✓ Gratis Lieferung in der Schweiz</span></div>
 </div>
 <div class="hero-art" aria-label="Illustration mit Nüssen und Trockenfrüchten">
   <img class="hero-photo" src="https://p3.hippopx.com/preview/816/298/assorted-nuts-white-ceramic-bowls-aerial-view-rustic-wooden-table-green-leaves-seeds-almonds-walnuts-cashews-granola.jpg" alt="Fotografie von Nüssen in Schalen">
 </div>
</section>
<section class="trust-strip"><div><b>100%</b><span>Produktinfos transparent</span></div><div><b>CHF</b><span>Klare Preisangaben</span></div><div><b>CH</b><span>Lieferung in der Schweiz kostenlos</span></div></section>
<section class="section">
 <div class="section-heading"><div><span class="eyebrow">AUSGEWÄHLT FÜR SIE</span><h2>Beliebte Produkte</h2></div><a class="text-link" href="index.php?page=shop">Alle Produkte ansehen →</a></div>
 <div class="product-grid">
 <?php foreach(array_slice($products,0,4,true) as $id=>$p): ?>
  <article class="product-card"><a href="index.php?page=product&id=<?=h($id)?>" class="product-art <?=h($p['color'])?>"><img src="<?=h($p['image'])?>" alt="<?=h($p['name'])?>" loading="lazy"><small><?=h($p['category'])?></small></a><div class="product-info"><a href="index.php?page=product&id=<?=h($id)?>" class="product-name"><?=h($p['name'])?></a><span class="weight"><?=h($p['weight'])?></span><div class="product-bottom"><b><?=money($p['price'])?></b><form method="post"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?=h($id)?>"><button class="add-btn" aria-label="In den Warenkorb">+</button></form></div></div></article>
 <?php endforeach; ?>
 </div>
</section>
<section class="banner"><div><span class="eyebrow">GUT ZU WISSEN</span><h2>Ihr Einkauf. Ohne Lieferkosten.</h2><p>Wir bieten kostenlose Lieferung innerhalb der Schweiz. Die voraussichtliche Lieferzeit und alle Bestelldetails bestätigen wir vor dem Versand.</p></div><a class="btn btn-light" href="index.php?page=shipping">Lieferinfos</a></section>
<section class="section story-row"><div class="story-art"><img src="https://p3.hippopx.com/preview/324/290/dried-fruits-close-up-colorful-assorted-figs-apricots-raisins-texture-healthy-snacks-dried-fruit-mix.jpg" alt="Fotografie von Trockenfrüchten" loading="lazy"></div><div><span class="eyebrow">ORLY DRY FRUITS</span><h2>Bewusst auswählen.<br><em>Mit Freude geniessen.</em></h2><p>Unser Sortiment verbindet Nüsse und Trockenfrüchte für vielseitige Genussmomente. Auf jeder Produktseite finden Sie Gewicht, Zutaten und wichtige Allergenhinweise.</p><a class="text-link" href="index.php?page=about">Mehr über uns →</a></div></section>
<?php elseif($page==='shop'): ?>
<section class="page-hero"><span class="eyebrow">UNSER SORTIMENT</span><h1>Nüsse & Trockenfrüchte</h1><p>Entdecken Sie unsere Auswahl. Alle Preise sind in Schweizer Franken angegeben.</p></section>
<section class="section shop-section"><div class="category-pills"><a href="#nuts">Alle</a><a href="#nuts">Nüsse</a><a href="#fruit">Trockenfrüchte</a><a href="#mix">Mischungen & Geschenke</a></div>
<div class="product-grid">
<?php foreach($products as $id=>$p): ?>
<article class="product-card"><a href="index.php?page=product&id=<?=h($id)?>" class="product-art <?=h($p['color'])?>"><img src="<?=h($p['image'])?>" alt="<?=h($p['name'])?>" loading="lazy"><small><?=h($p['category'])?></small></a><div class="product-info"><a href="index.php?page=product&id=<?=h($id)?>" class="product-name"><?=h($p['name'])?></a><span class="weight"><?=h($p['weight'])?></span><p class="card-desc"><?=h($p['description'])?></p><div class="product-bottom"><b><?=money($p['price'])?></b><form method="post"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?=h($id)?>"><button class="add-btn">+</button></form></div></div></article>
<?php endforeach; ?>
</div><p class="small-note">Hinweis: Produktpreise, Gewichte, Verfügbarkeit, Herkunft, Zutaten und Allergeninformationen sind vor dem Verkaufsstart anhand der tatsächlich angebotenen Ware zu überprüfen und gegebenenfalls anzupassen.</p>
</section>
<?php elseif($page==='product' && $selected): $id=$_GET['id']; ?>
<section class="section product-detail"><div class="detail-art <?=h($selected['color'])?>"><img src="<?=h($selected['image'])?>" alt="<?=h($selected['name'])?>"></div><div class="detail-copy"><span class="eyebrow"><?=h($selected['category'])?></span><h1><?=h($selected['name'])?></h1><div class="detail-price"><?=money($selected['price'])?></div><p class="weight"><?=h($selected['weight'])?></p><p><?=h($selected['description'])?></p><form method="post" class="add-form"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?=h($id)?>"><label>Menge <input type="number" name="qty" value="1" min="1" max="20"></label><button class="btn">In den Warenkorb</button></form><div class="detail-facts"><p><b>Lieferung:</b> Kostenlos innerhalb der Schweiz.</p><p><b>Zutaten:</b> <?=h($selected['ingredients'])?></p><p><b>Allergene:</b> <?=h($selected['allergens'])?></p><p><b>Herkunft:</b> <?=h($selected['origin'])?></p></div></div></section>
<?php elseif($page==='cart'): ?>
<section class="page-hero"><span class="eyebrow">IHRE AUSWAHL</span><h1>Warenkorb</h1></section><section class="section narrow">
<?php if(!$items): ?><div class="empty-state"><div>🛍️</div><h2>Ihr Warenkorb ist noch leer.</h2><p>Entdecken Sie unsere Nüsse und Trockenfrüchte.</p><a class="btn" href="index.php?page=shop">Zum Shop</a></div>
<?php else: ?><form method="post"><input type="hidden" name="action" value="update"><div class="cart-table"><?php foreach($items as $it): ?><div class="cart-row"><div class="cart-emoji"><?=h($it['icon'])?></div><div class="cart-product"><b><?=h($it['name'])?></b><small><?=h($it['weight'])?></small></div><b><?=money($it['price'])?></b><input aria-label="Menge" type="number" name="qty[<?=h($it['id'])?>]" value="<?=$it['qty']?>" min="0" max="99"><b><?=money($it['subtotal'])?></b></div><?php endforeach; ?></div><button class="btn btn-outline">Warenkorb aktualisieren</button></form><div class="total-box"><div><span>Zwischensumme</span><b><?=money($total)?></b></div><div><span>Lieferung</span><b>Kostenlos</b></div><div class="grand"><span>Gesamtsumme</span><b><?=money($total)?></b></div><p>Die endgültige Bestätigung und allfällige steuerliche Angaben erhalten Sie vor dem Versand.</p><a class="btn" href="index.php?page=checkout">Weiter zur Bestellung</a></div><?php endif; ?>
</section>
<?php elseif($page==='checkout'): ?>
<section class="page-hero"><span class="eyebrow">FAST GESCHAFFT</span><h1>Bestellanfrage</h1><p>Prüfen Sie Ihre Angaben. Es fallen keine Lieferkosten innerhalb der Schweiz an.</p></section><section class="section checkout-layout">
<?php if(!$items): ?><div class="empty-state"><h2>Ihr Warenkorb ist leer.</h2><a class="btn" href="index.php?page=shop">Zum Shop</a></div><?php else: ?>
<form method="post" class="checkout-form"><input type="hidden" name="action" value="checkout"><h2>Lieferadresse</h2><div class="field-grid"><label>Vor- und Nachname *<input required name="name" autocomplete="name"></label><label>E-Mail-Adresse *<input required type="email" name="email" autocomplete="email"></label><label>Strasse und Hausnummer *<input required name="street" autocomplete="street-address"></label><label>PLZ *<input required name="zip" autocomplete="postal-code"></label><label>Ort *<input required name="city" autocomplete="address-level2"></label><label>Land<input name="country" value="Schweiz"></label><label>Telefon (optional)<input name="phone" type="tel" autocomplete="tel"></label></div><label>Nachricht (optional)<textarea name="notes" rows="3"></textarea></label><label class="consent"><input type="checkbox" name="consent" required> Ich habe die <a href="index.php?page=privacy">Datenschutzhinweise</a> gelesen.</label><p class="small-note">Mit dem Absenden senden Sie eine Bestellanfrage. Es wird hier keine Online-Zahlung ausgelöst. Die Bestellung wird erst nach Prüfung und Bestätigung durch Orly Dry Fruits verbindlich. Zahlungsart und voraussichtlicher Versand werden separat bestätigt.</p><button class="btn">Bestellanfrage senden</button></form>
<aside class="order-summary"><h2>Ihre Bestellung</h2><?php foreach($items as $it): ?><div><span><?=h($it['name'])?> × <?=$it['qty']?></span><b><?=money($it['subtotal'])?></b></div><?php endforeach; ?><div><span>Lieferung</span><b>Kostenlos</b></div><div class="grand"><span>Total</span><b><?=money($total)?></b></div></aside>
<?php endif; ?></section>
<?php elseif($page==='order-success'): $order=$_SESSION['last_order'] ?? null; ?>
<section class="section narrow empty-state success"><div>✓</div><span class="eyebrow">VIELEN DANK</span><h1>Ihre Anfrage ist eingegangen.</h1><?php if($order): ?><p>Referenznummer: <b><?=h($order['order_id'])?></b></p><p>Wir haben Ihre Bestellanfrage lokal erfasst. Bitte kontaktieren Sie uns unter <a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a>, falls Sie innerhalb angemessener Zeit keine Rückmeldung erhalten.</p><p><b>Gesamtsumme:</b> <?=money((float)$order['total'])?> · Lieferung kostenlos</p><?php else: ?><p>Vielen Dank für Ihren Besuch.</p><?php endif; ?><a class="btn" href="index.php?page=shop">Weiter einkaufen</a></section>
<?php elseif($page==='about'): ?>
<section class="page-hero"><span class="eyebrow">ÜBER ORLY</span><h1>Einfach gut geniessen.</h1><p>Ein Sortiment für alle, die Nüsse und Trockenfrüchte gerne in ihren Alltag integrieren.</p></section><section class="section text-page"><h2>Willkommen bei Orly Dry Fruits</h2><p>Orly Dry Fruits bietet eine Auswahl an Nüssen und Trockenfrüchten. Ob als Snack zwischendurch, als Zutat fürs Frühstück oder zum Verfeinern Ihrer Lieblingsrezepte – hier finden Sie verschiedene Produkte an einem Ort.</p><h2>Transparente Produktinformationen</h2><p>Wir möchten, dass Sie vor Ihrer Bestellung wissen, was Sie kaufen. Deshalb sollen Produktseiten Gewicht, Zutaten, Allergene und Herkunft klar ausweisen. Bitte prüfen Sie diese Angaben vor Veröffentlichung anhand der tatsächlichen Produktetiketten.</p><h2>Lieferung in der Schweiz</h2><p>Die Lieferung innerhalb der Schweiz ist kostenlos. Lieferzeiten und Verfügbarkeit werden vor der Bestellbestätigung mitgeteilt.</p></section>
<?php elseif($page==='contact'): ?>
<section class="page-hero"><span class="eyebrow">WIR SIND FÜR SIE DA</span><h1>Kontakt</h1><p>Fragen zu Produkten oder einer Bestellung? Schreiben Sie uns.</p></section><section class="section contact-grid"><div class="contact-card"><span>✉</span><h2>E-Mail</h2><a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a><p>Bitte geben Sie bei Bestellfragen Ihre Referenznummer an.</p></div><div class="contact-card"><span>☎</span><h2>Telefon</h2><a href="tel:<?=h(STORE_PHONE)?>"><?=h(STORE_PHONE_DISPLAY)?></a><p>Rufen Sie uns bei Fragen zu Produkten oder Bestellungen an.</p></div><div class="contact-card"><span>⌖</span><h2>Geschäftsadresse</h2><p><?=h(STORE_ADDRESS)?></p><p class="small-note">Bitte ergänzen Sie im Impressum den vollständigen rechtlichen Namen des Betreibers und weitere gesetzlich erforderliche Angaben.</p></div></section>
<?php elseif($page==='shipping'): ?>
<section class="page-hero"><span class="eyebrow">GUT ZU WISSEN</span><h1>Lieferung & Rückgabe</h1></section><section class="section text-page"><h2>Liefergebiet und Kosten</h2><p>Die Lieferung ist innerhalb der Schweiz kostenlos. Lieferungen ausserhalb der Schweiz werden derzeit nicht angeboten.</p><h2>Lieferzeit</h2><p>Die voraussichtliche Lieferzeit wird Ihnen nach Prüfung der Verfügbarkeit vor der verbindlichen Bestellbestätigung mitgeteilt. Bitte veröffentlichen Sie keine festen Lieferfristen, bevor diese betrieblich sichergestellt sind.</p><h2>Bestellung und Zahlung</h2><p>Das Formular auf dieser Website übermittelt eine Bestellanfrage. Es findet keine automatische Online-Zahlung statt. Die Bestellung wird erst nach manueller Prüfung und Bestätigung durch den Betreiber verbindlich. Zahlungsart, allfällige Steuern und weitere Kosten werden vor der Bestätigung klar kommuniziert.</p><h2>Rückgabe und Reklamationen</h2><p>Bei beschädigten, falschen oder mangelhaften Lieferungen kontaktieren Sie uns bitte zeitnah per E-Mail mit Ihrer Bestellreferenz und einer Beschreibung des Problems. Die konkreten Rückgabe- und Gewährleistungsbedingungen müssen vor dem Verkaufsstart vom Betreiber rechtlich geprüft und ergänzt werden. Bei Lebensmitteln können besondere Hygiene- und Verderblichkeitsregeln gelten.</p><h2>Kontakt</h2><p><a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a></p></section>
<?php elseif($page==='privacy'): ?>
<section class="page-hero"><span class="eyebrow">RECHTLICHES</span><h1>Datenschutzerklärung</h1></section><section class="section text-page"><p><b>Stand: Dezember 2026 – Entwurf zur Prüfung</b></p><p>Diese Datenschutzerklärung ist eine allgemeine Vorlage und muss vor Veröffentlichung an die tatsächlichen Datenbearbeitungen, Hosting-Anbieter, eingesetzten Dienste und die rechtliche Situation des Betreibers angepasst werden.</p><h2>Verantwortliche Stelle</h2><p>Orly Dry Fruits<br><?=h(STORE_ADDRESS)?><br>E-Mail: <a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a><br>Telefon: <a href="tel:<?=h(STORE_PHONE)?>"><?=h(STORE_PHONE_DISPLAY)?></a><br><b>Vollständigen rechtlichen Namen des Betreibers ergänzen.</b></p><h2>Welche Daten wir bearbeiten</h2><p>Wenn Sie eine Bestellanfrage senden, bearbeiten wir die von Ihnen angegebenen Kontakt- und Lieferdaten sowie die ausgewählten Produkte, um Ihre Anfrage zu prüfen und zu beantworten. Bitte übermitteln Sie keine unnötigen sensiblen Informationen.</p><h2>Server-Protokolle</h2><p>Beim Besuch der Website können technische Daten wie IP-Adresse, Datum und Uhrzeit, aufgerufene Seite, Browserinformationen und Referrer in Server-Logdateien verarbeitet werden. Umfang und Speicherdauer richten sich nach den Einstellungen des Hosting-Anbieters.</p><h2>Speicherung und Weitergabe</h2><p>Bestellanfragen werden auf dem Webserver gespeichert, damit sie bearbeitet werden können. Der Betreiber muss Zugriffsschutz, Löschfristen und Datensicherungen festlegen. Daten werden nur weitergegeben, soweit dies zur Bearbeitung der Anfrage, zur Vertragserfüllung, aufgrund einer gesetzlichen Pflicht oder mit Ihrer Einwilligung erforderlich ist.</p><h2>Cookies und Analyse</h2><p>Diese Vorlage setzt keine Werbe- oder Analyse-Cookies voraus. Falls Sie Google Analytics, Google Ads Conversion Tracking, Remarketing, Meta Pixel oder andere Dienste einbauen, müssen diese hier korrekt beschrieben und gegebenenfalls Einwilligungsmechanismen eingerichtet werden.</p><h2>Ihre Rechte und Kontakt</h2><p>Sie können sich unter <a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a> melden, wenn Sie Fragen zu Ihren Personendaten haben oder Ihre gesetzlichen Rechte ausüben möchten. Die Erklärung ist vor Veröffentlichung rechtlich zu prüfen.</p></section>
<?php elseif($page==='impressum'): ?>
<section class="page-hero"><h1>Impressum</h1><p>Verantwortlich für den Inhalt dieser Website.</p></section>
<section class="section text-page">
<h2>Responsible for the content of this website</h2>
<p>Orlydryfruit – Dry fruits and nuts<br><?=h(STORE_ADDRESS)?></p>
<h2>Contact options</h2>
<p>Email: <a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a><br>Phone / WhatsApp: <a href="tel:<?=h(STORE_PHONE)?>"><?=h(STORE_PHONE_DISPLAY)?></a></p>
<h2>Disclaimer</h2>
<p>The author assumes no liability for the accuracy, completeness, or timeliness of the information provided.</p>
</section>
<?php elseif($page==='terms'): ?>
<section class="page-hero"><span class="eyebrow">RECHTLICHES</span><h1>Allgemeine Geschäftsbedingungen</h1></section><section class="section text-page"><p><b>Entwurf – vor Veröffentlichung rechtlich prüfen und vervollständigen.</b></p><h2>Geltungsbereich</h2><p>Diese Bedingungen sollen für Bestellanfragen und Käufe über Orly Dry Fruits gelten. Der Betreiber muss seine vollständige rechtliche Identität und die anwendbaren Bedingungen ergänzen.</p><h2>Produkte und Preise</h2><p>Produktbeschreibungen, Gewichte, Zutaten, Allergene, Verfügbarkeit und Preise sind vor der Bestellung zu prüfen. Alle auf dieser Website angezeigten Preise sind in CHF angegeben. Die endgültige Bestätigung enthält den Gesamtbetrag und alle allfälligen zusätzlichen Kosten.</p><h2>Bestellanfrage und Vertragsschluss</h2><p>Das Absenden des Formulars ist zunächst eine unverbindliche Bestellanfrage. Ein Vertrag kommt erst zustande, wenn der Betreiber die Bestellung ausdrücklich bestätigt.</p><h2>Lieferung und Zahlung</h2><p>Die Lieferung innerhalb der Schweiz ist kostenlos. Lieferzeit und Zahlungsart werden vor der verbindlichen Bestätigung mitgeteilt.</p><h2>Mängel und Kontakt</h2><p>Bei Fragen oder Beanstandungen kontaktieren Sie bitte <a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a>. Die konkreten gesetzlichen und vertraglichen Rechte bleiben vorbehalten.</p></section>
<?php endif; ?>
</main>
<footer class="footer"><div class="footer-main"><div><a class="brand brand-footer" href="index.php"><span class="brand-mark">O</span><span>ORLY <small>DRY FRUITS</small></span></a><p>Nüsse und Trockenfrüchte für genussvolle Momente.</p></div><div><b>Shop</b><a href="index.php?page=shop">Alle Produkte</a><a href="index.php?page=shipping">Lieferung & Rückgabe</a></div><div><b>Informationen</b><a href="index.php?page=about">Über uns</a><a href="index.php?page=contact">Kontakt</a><a href="index.php?page=privacy">Datenschutz</a><a href="index.php?page=impressum">Impressum</a><a href="index.php?page=terms">AGB</a></div><div><b>Kontakt</b><p><a href="mailto:<?=h(STORE_EMAIL)?>"><?=h(STORE_EMAIL)?></a></p><p><a href="tel:<?=h(STORE_PHONE)?>"><?=h(STORE_PHONE_DISPLAY)?></a></p><p><?=h(STORE_ADDRESS)?></p></div></div><div class="footer-bottom"><span>© <?=date('Y')?> Orly Dry Fruits</span><span>Alle Preise in CHF · Kostenlose Lieferung in der Schweiz</span></div></footer>
</body></html>
