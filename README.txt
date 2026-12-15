ORLY DRY FRUITS – PHP STORE
=================================

INSTALLATION (cPanel)
1. Extract this ZIP on your computer.
2. Open cPanel > File Manager > public_html (or the folder for your domain).
3. Upload the ZIP and use Extract.
4. Make sure index.php, config.php, .htaccess and the assets folder are directly inside the website root.
5. Open your domain in a browser. The website requires PHP 8.0+ and PHP sessions.
6. Test the cart and submit a test order before advertising.

IMPORTANT BEFORE GOING LIVE
---------------------------
This is a starter storefront, not a legal or Google Ads approval guarantee.
The website intentionally does not contain visitor-based redirects, cloaking, bot exclusions or different pages for reviewers.

1. Verify that you are legally entitled to operate this store and that the business address and email are real and monitored.
2. Complete the Impressum page (footer > Impressum) and privacy page with the full legal name of the responsible business/operator. Replace every square-bracket placeholder with verified information; do not publish the page with placeholders still present. Add the legal form, authorised representative, register/UID and VAT details only where applicable and verified.
3. Confirm that the products are actually stocked and can be delivered. The product prices, weights, origin, ingredient, allergen and availability information in config.php are starter examples. Replace them with accurate information for your actual goods before accepting orders or advertising.
4. Check Swiss food labelling, consumer, privacy, tax/VAT, business registration and e-commerce obligations with a qualified local adviser. The legal pages are editable starter drafts, not legal advice.
5. The checkout currently collects a request only. It does NOT process card payments, TWINT, PayPal or bank payments. It stores order requests in storage/orders.json. You must review each request and manually contact the customer. Configure a proper payment/order system before claiming instant paid checkout.
6. Set the storage directory permissions so PHP can write orders.json (usually 755 or 775 depending on hosting). Keep storage protected by its .htaccess. Ask your host if the server does not support Apache .htaccess rules.
7. Configure HTTPS/SSL and force HTTPS through your hosting control panel once SSL is active.
8. Add your real return/refund policy, delivery estimates, product photos, and any required tax/pricing details.
9. If you install Google Analytics, Google Ads conversion tracking, remarketing, consent tools or other third-party services, update the privacy policy and consent setup accordingly.
10. Use the exact same destination and content for ordinary visitors and ad reviewers. Do not add geo-redirects, mouse redirects, hidden content or cloaking.

CUSTOMISING PRICES AND PRODUCTS
-------------------------------
Edit config.php. Each product has a price (numeric CHF), weight, description, ingredients, allergens and origin.
All displayed prices are formatted as CHF with two decimal places.
Prices currently included are sample values and must be checked against your real selling prices before launch.

ORDER STORAGE
-------------
Order requests are saved to storage/orders.json on your hosting account. This file contains personal data. It is blocked from direct web access by storage/.htaccess and the root rewrite rule. Protect your cPanel account, use strong passwords, keep backups secure, and delete records when no longer required by your retention obligations.

CONTACT
-------
service@orlydryfruits.byet.host
Hofwiesenstrasse 369, 8050 Zürich, Switzerland
Telefon: +41 79 108 38 33

The Impressum page is included in the footer. It intentionally contains placeholders for the operator legal name and other business details that were not provided. Complete and verify these before publishing.

PRODUCT PHOTOS
--------------
Product cards and detail pages now display real food photographs instead of emoji illustrations. Images are loaded from Hippopx image URLs and its photo pages indicate public-domain / free-for-commercial-use licensing. The website requires an internet connection to load these remotely hosted images. Before commercial launch, retain the source/license records and consider downloading and self-hosting licensed originals if your hosting provider permits. Photos are illustrative and are not guaranteed to depict the exact batch, grade, packaging or supplied product. Do not present them as exact product-packaging photographs.

Telefonkontakt: +41 79 108 38 33 (tel:+41791083833).
