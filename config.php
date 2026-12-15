<?php
declare(strict_types=1);
session_start();

define('STORE_NAME', 'Orly Dry Fruits');
define('STORE_EMAIL', 'service@orlydryfruits.byet.host');
define('STORE_PHONE', '+41791083833');
define('STORE_PHONE_DISPLAY', '+41 79 108 38 33');
define('STORE_ADDRESS', 'Hofwiesenstrasse 369, 8050 Zürich, Switzerland');
define('CURRENCY', 'CHF');
define('CURRENCY_SYMBOL', 'CHF');

$products = [
  'mandeln' => ['name'=>'Premium Mandeln','category'=>'Nüsse','price'=>12.90,'weight'=>'500 g','description'=>'Knackige Mandeln für den täglichen Genuss, zum Backen oder als Snack.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Mandeln','allergens'=>'Enthält Mandeln (Schalenfrüchte).','icon'=>'🌰','image'=>'https://p3.hippopx.com/preview/910/783/brown-almond-nuts-white-ceramic-bowl-organic-almonds-healthy-snacking-close-up-view-almond-nuts-white-bowl-healthy-snacks-almond-health-benefits-almond-nutrition.jpg','color'=>'peach'],
  'cashews' => ['name'=>'Cashewkerne','category'=>'Nüsse','price'=>14.50,'weight'=>'500 g','description'=>'Milde, cremige Cashewkerne – pur, im Müsli oder in herzhaften Gerichten.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Cashewkerne','allergens'=>'Enthält Cashewkerne (Schalenfrüchte).','icon'=>'🥜','image'=>'https://p3.hippopx.com/preview/38/774/cashew-nuts-red-container-organic-cashews-healthy-snacking-close-up-dark-background-red-bowl-snack-nuts-cashews.jpg','color'=>'cream'],
  'pistazien' => ['name'=>'Pistazien','category'=>'Nüsse','price'=>16.90,'weight'=>'250 g','description'=>'Aromatische Pistazien als feiner Snack und vielseitige Zutat.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Pistazien','allergens'=>'Enthält Pistazien (Schalenfrüchte).','icon'=>'🟢','image'=>'https://p3.hippopx.com/preview/57/39/pistachios-pistachio-nuts-white-bowl-white-background-top-view-healthy-snacks-nuts-food-photography-pistachio-shells-minimalistic.jpg','color'=>'mint'],
  'walnuesse' => ['name'=>'Walnusskerne','category'=>'Nüsse','price'=>11.90,'weight'=>'500 g','description'=>'Herzhaft-nussige Walnusskerne für Salate, Müesli und zum Backen.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Walnusskerne','allergens'=>'Enthält Walnüsse (Schalenfrüchte).','icon'=>'🌰','image'=>'https://p3.hippopx.com/preview/285/503/walnuts-almonds-glass-jar-wooden-tray-high-angle-shot-nuts-healthy-snacks-glass-bowl-natural-ingredients-food-photography.jpg','color'=>'brown'],
  'datteln' => ['name'=>'Medjool Datteln','category'=>'Trockenfrüchte','price'=>13.90,'weight'=>'500 g','description'=>'Weiche, natürlich süsse Datteln – köstlich als Snack oder zum Verfeinern.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Datteln','allergens'=>'Kann Spuren anderer Schalenfrüchte enthalten, sofern in derselben Anlage verarbeitet. Angaben vor Verkauf prüfen.','icon'=>'🌴','image'=>'https://p3.hippopx.com/preview/590/441/dried-dates-glass-container-healthy-fruit-nutritious-fruit-close-up-white-background-glass-bowl-dried-fruits-date-fruit-healthy-snack.jpg','color'=>'date'],
  'rosinen' => ['name'=>'Saftige Rosinen','category'=>'Trockenfrüchte','price'=>7.90,'weight'=>'500 g','description'=>'Süsse Rosinen für Müesli, Gebäck und kleine Genussmomente.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Rosinen','allergens'=>'Allergen- und Zusatzstoffangaben vor Verkauf prüfen.','icon'=>'🍇','image'=>'https://p3.hippopx.com/preview/277/67/raisins-close-up-shot-golden-raisins-natural-texture-vibrant-colors-dried-grapes-close-up-view-food-photography-healthy-snacks-dried-fruit.jpg','color'=>'grape'],
  'haselnuesse' => ['name'=>'Haselnusskerne','category'=>'Nüsse','price'=>13.50,'weight'=>'500 g','description'=>'Vollmundige Haselnusskerne für Snacks, Desserts und Backideen.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Haselnusskerne','allergens'=>'Enthält Haselnüsse (Schalenfrüchte).','icon'=>'🌰','image'=>'https://p1.hippopx.com/preview/783/55/658/nut-walnut-brazil-nut-hazelnut.jpg','color'=>'hazel'],
  'mix' => ['name'=>'Nuss-Mix','category'=>'Mischungen','price'=>15.90,'weight'=>'500 g','description'=>'Eine ausgewogene Mischung verschiedener Nüsse für abwechslungsreiche Snackpausen.','origin'=>'Zusammensetzung und Herkunft vor Verkauf festlegen','ingredients'=>'Nussmischung – genaue Zusammensetzung vor Verkauf ergänzen','allergens'=>'Kann verschiedene Schalenfrüchte enthalten. Zusammensetzung und Spurenhinweise vor Verkauf ergänzen.','icon'=>'🥣','image'=>'https://p3.hippopx.com/preview/816/298/assorted-nuts-white-ceramic-bowls-aerial-view-rustic-wooden-table-green-leaves-seeds-almonds-walnuts-cashews-granola.jpg','color'=>'mix'],
  'aprikosen' => ['name'=>'Getrocknete Aprikosen','category'=>'Trockenfrüchte','price'=>9.90,'weight'=>'500 g','description'=>'Fruchtig-aromatische Aprikosen für unterwegs, zum Backen und fürs Frühstück.','origin'=>'Herkunft bitte vor Verkauf ergänzen','ingredients'=>'Getrocknete Aprikosen – mögliche Zusatzstoffe vor Verkauf prüfen','allergens'=>'Zusatzstoff- und Allergenangaben vor Verkauf prüfen.','icon'=>'🍑','image'=>'https://p3.hippopx.com/preview/324/290/dried-fruits-close-up-colorful-assorted-figs-apricots-raisins-texture-healthy-snacks-dried-fruit-mix.jpg','color'=>'apricot'],
  'geschenkbox' => ['name'=>'Nuss-Genussbox','category'=>'Geschenkideen','price'=>29.90,'weight'=>'ca. 1 kg','description'=>'Eine Geschenkbox mit ausgewählten Nuss- und Trockenfrucht-Spezialitäten. Inhalt vor Versand festlegen.','origin'=>'Zusammenstellung vor Verkauf festlegen','ingredients'=>'Sortiment variiert – vollständige Zutatenliste muss der gelieferten Box beiliegen.','allergens'=>'Kann verschiedene Schalenfrüchte enthalten.','icon'=>'🎁','image'=>'https://p3.hippopx.com/preview/816/298/assorted-nuts-white-ceramic-bowls-aerial-view-rustic-wooden-table-green-leaves-seeds-almonds-walnuts-cashews-granola.jpg','color'=>'gift'],
];

function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function money(float $amount): string { return 'CHF ' . number_format($amount, 2, '.', "'"); }
function cart_count(): int { return array_sum($_SESSION['cart'] ?? []); }
function cart_items(array $products): array {
  $items = [];
  foreach (($_SESSION['cart'] ?? []) as $id=>$qty) {
    if (isset($products[$id]) && $qty > 0) {
      $p = $products[$id]; $p['id']=$id; $p['qty']=(int)$qty; $p['subtotal']=$p['price']*$qty; $items[]=$p;
    }
  }
  return $items;
}
function cart_total(array $items): float { return array_sum(array_column($items, 'subtotal')); }
function redirect(string $to): never { header('Location: '.$to); exit; }
