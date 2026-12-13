<div align="center">

<img src="./docs/readme/hero.svg" width="100%" alt="Brread! Your Bread. Your Scoop. Your Happiness. Ice cream sandwiches in the Singapore street-cart style, built in Jakarta, with a full staff portal behind them." />

<img src="./docs/readme/ticker.svg" width="100%" alt="Built with Laravel 13, PHP 8.3, Tailwind CSS 4, Alpine.js, Vite, Sanctum, PhpSpreadsheet, SQLite, Docker and PHPUnit" />

<a href="https://github.com/vassellenha/KWU-BRREAD/actions/workflows/ci.yml"><img src="https://github.com/vassellenha/KWU-BRREAD/actions/workflows/ci.yml/badge.svg" alt="CI status: tests and asset build on every push" /></a>

<br />

<a href="#build-it-layer-by-layer"><img src="./docs/readme/path-order.svg" width="32%" alt="Order a sandwich: browse the menu and the builder" /></a>
<a href="#staff-manual"><img src="./docs/readme/path-shop.svg" width="32%" alt="Run the shop: stock, people, cash and sales" /></a>
<a href="#run-it-locally"><img src="./docs/readme/path-code.svg" width="32%" alt="Run the code: local and Docker setup" /></a>

<img src="./docs/readme/stats.svg" width="100%" alt="24 sandwich combinations, 7 ingredients, 4 staff modules and 4 roles" />

<img src="./docs/readme/marquee.svg" width="100%" alt="Bread, scoop, happiness, scrolling in two directions" />

<sub><a href="#what-it-is">What it is</a> &nbsp;·&nbsp; <a href="#build-it-layer-by-layer">Builder</a> &nbsp;·&nbsp; <a href="#features">Features</a> &nbsp;·&nbsp; <a href="#what-happens-at-checkout">Checkout</a> &nbsp;·&nbsp; <a href="#staff-manual">Staff manual</a> &nbsp;·&nbsp; <a href="#tech-stack">Tech stack</a> &nbsp;·&nbsp; <a href="#run-it-locally">Run it</a></sub>

</div>

<img src="./docs/readme/banner-01.svg" width="100%" alt="Section 1: The Shop" />

## What it is

Brread! sells ice cream sandwiches: one slice of soft bread folded around a slab of ice cream, the way an Uncle cart does it on Orchard Road. Customers design each sandwich in a live builder and order it from the storefront.

The same app contains the back office. Staff sign in to a portal that tracks ingredient stock, employees, cash flow and sales, and every order a customer places feeds all four. Stock (MRP), Accounting and Sales are currently switched off on the live site through `config/staff.php`; their code and data stay in place, and `STAFF_HIDDEN_MODULES=` (empty) turns them back on.

### From bread to doorstep

<div align="center">
<img src="./docs/readme/delivery.svg" width="100%" alt="A delivery rider with a pink insulated Brread! box rides through a Jakarta street at sunset" />
</div>

<table>
<tr>
<td width="33%" valign="top">
<img src="./docs/readme/step-1.png" width="100%" alt="White and whole wheat bread slices stacked beside stalks of wheat" /><br />
<b>Pick your bread</b><br />
Plain white for the classic soft bite, or whole wheat for something heartier.
</td>
<td width="33%" valign="top">
<img src="./docs/readme/step-2.png" width="100%" alt="Slabs of vanilla, strawberry and chocolate ice cream, whole and sliced" /><br />
<b>Slice your ice cream</b><br />
Vanilla, strawberry or chocolate, hand-sliced from a block.
</td>
<td width="33%" valign="top">
<img src="./docs/readme/step-3.png" width="100%" alt="A finished sandwich with peanuts next to a pink insulated delivery bag" /><br />
<b>Pack it cold</b><br />
Every order goes into insulated foil for delivery across Jakarta.
</td>
</tr>
</table>

### Meet the sandwiches

<div align="center">
<img src="./docs/readme/gallery.svg" width="100%" alt="Slideshow: the Singapore street cart, a hand-held strawberry sandwich, and the strawberry, chocolate, vanilla and vanilla with chocolate sauce sandwiches" />
</div>

<img src="./docs/readme/banner-02.svg" width="100%" alt="Section 2: The Builder" />

## Build it layer by layer

<div align="center">
<img src="./docs/readme/builder-demo.svg" width="100%" alt="Animated builder: the stacked preview changes as bread, ice cream and toppings are picked, and the total updates from Rp 14,000 to Rp 21,000" />
</div>

<sub>The loop above steps through six sandwiches, from Rp 14,000 (white bread and vanilla) to Rp 21,000 (wheat bread, chocolate, both toppings).</sub>

The builder stacks a photo of every ingredient you pick and shows the result as you go. **Exploded View** pulls the layers apart, and the signature combos fill a whole sandwich in one click.

<table>
<tr><th width="33%">Bread</th><th width="33%">Ice cream</th><th width="33%">Toppings</th></tr>
<tr>
<td valign="top" align="center"><img src="./docs/readme/menu-white-bread.png" width="100%" alt="Plain White Bread" /><br /><b>Plain White Bread</b><br />Rp 6,000</td>
<td valign="top" align="center"><img src="./docs/readme/menu-vanilla.png" width="100%" alt="Vanilla" /><br /><b>Vanilla</b><br />Rp 8,000</td>
<td valign="top" align="center"><img src="./docs/readme/menu-chocolate-sauce.png" width="100%" alt="Chocolate Sauce" /><br /><b>Chocolate Sauce</b><br />Rp 3,000</td>
</tr>
<tr>
<td valign="top" align="center"><img src="./docs/readme/menu-wheat-bread.png" width="100%" alt="Whole Wheat Bread" /><br /><b>Whole Wheat Bread</b><br />Rp 7,000</td>
<td valign="top" align="center"><img src="./docs/readme/menu-strawberry.png" width="100%" alt="Strawberry" /><br /><b>Strawberry</b><br />Rp 8,000</td>
<td valign="top" align="center"><img src="./docs/readme/menu-sprinkles.png" width="100%" alt="Rainbow Sprinkles" /><br /><b>Rainbow Sprinkles</b><br />Rp 3,000</td>
</tr>
<tr>
<td valign="middle" align="center"><b>224 combinations</b><br />2 breads × 7 flavors × 16 topping choices (any mix of the four)</td>
<td valign="top" align="center"><img src="./docs/readme/menu-chocolate.png" width="100%" alt="Chocolate" /><br /><b>Chocolate</b><br />Rp 8,000</td>
<td valign="middle" align="center"><b>Rp 14,000 to Rp 27,000</b><br />per sandwich at the seeded prices</td>
</tr>
<tr>
<td valign="middle" align="center"><b>More flavors</b><br />Neapolitan, Durian Musang King, Es Teler and Matcha, Rp 8,000 each</td>
<td valign="top" align="center"><img src="./public/img/ingredients/icecream-matcha.webp" width="100%" alt="Matcha" /><br /><b>Matcha</b><br />Rp 8,000</td>
<td valign="top" align="center"><img src="./public/img/ingredients/topping-marshmallow-mini.webp" width="100%" alt="Marshmallow Mini" /><br /><b>Marshmallow Mini</b><br />Rp 3,000<br /><img src="./public/img/ingredients/topping-gummy-bears.webp" width="100%" alt="Yupi Gummy Bear Mini" /><br /><b>Yupi Gummy Bear Mini</b><br />Rp 3,000</td>
</tr>
</table>

A sandwich takes exactly one bread and one ice cream, and each topping at most once.

### Flavor lab

Open a flavor to see what the seeded catalog says about it.

<details>
<summary><b>Vanilla</b></summary>
<br />
<table>
<tr>
<td width="40%" valign="top"><img src="./docs/readme/flavor-vanilla.jpg" width="100%" alt="A vanilla ice cream sandwich on white bread" /></td>
<td valign="top">

Rp 8,000 per sandwich.<br />Seeded with **120** in stock and a reorder point of **40**.<br />The photo shows it on plain white bread.

</td>
</tr>
</table>
</details>

<details>
<summary><b>Strawberry</b></summary>
<br />
<table>
<tr>
<td width="40%" valign="top"><img src="./docs/readme/flavor-strawberry.jpg" width="100%" alt="A strawberry ice cream sandwich on white bread with rainbow sprinkles" /></td>
<td valign="top">

Rp 8,000 per sandwich.<br />Seeded with **120** in stock and a reorder point of **40**.<br />The photo adds Rainbow Sprinkles, which are Rp 3,000 more.

</td>
</tr>
</table>
</details>

<details>
<summary><b>Chocolate</b></summary>
<br />
<table>
<tr>
<td width="40%" valign="top"><img src="./docs/readme/flavor-chocolate.jpg" width="100%" alt="A chocolate ice cream sandwich on whole wheat bread" /></td>
<td valign="top">

Rp 8,000 per sandwich.<br />Seeded with only **35** in stock against a reorder point of **40**, so a fresh install shows a low-stock alert for it in MRP right away.<br />The photo shows it on whole wheat bread.

</td>
</tr>
</table>
</details>

<details>
<summary><b>Chocolate Sauce</b></summary>
<br />
<table>
<tr>
<td width="40%" valign="top"><img src="./docs/readme/flavor-sauce.jpg" width="100%" alt="A vanilla sandwich on whole wheat bread with chocolate sauce drizzled over the top" /></td>
<td valign="top">

A Rp 3,000 topping, seeded with **300** in stock and a reorder point of **60**.<br />Each topping can be added once, and all four toppings can be combined.

</td>
</tr>
</table>
</details>

<details>
<summary><b>Matcha</b></summary>
<br />
<table>
<tr>
<td width="40%" valign="top"><img src="./public/img/ingredients/icecream-matcha.webp" width="100%" alt="A slab of matcha ice cream" /></td>
<td valign="top">

Rp 8,000 per sandwich, seeded with **120** in stock and a reorder point of **40** (the same numbers as Vanilla).<br />An earthy, dull green tea cream (#7f9a55 to #8fa862, darker than the pandan in Es Teler) with fine dark tea specks, a thin dusting of matcha powder on the top and the rims, small air bubbles and ice crystals on the cut sides, and a matte finish. The textures are baked by `scripts/build_studio3d_flavors.py`; an owner's own `albedo.webp`, `surface.webp` or `frost.webp` dropped into `public/img/studio/flavors/matcha/` replaces the generated one in the Studio.

</td>
</tr>
</table>
</details>

<details>
<summary><b>Marshmallow Mini</b> and <b>Yupi Gummy Bear Mini</b></summary>
<br />
<table>
<tr>
<td width="40%" valign="top"><img src="./public/img/ingredients/topping-marshmallow-mini.webp" width="100%" alt="Mini marshmallows in cream and pastel pink" /><br /><img src="./public/img/ingredients/topping-gummy-bears.webp" width="100%" alt="Mini gummy bears in red, orange, yellow and green" /></td>
<td valign="top">

Rp 3,000 each, seeded with **300** in stock and a reorder point of **60** (the same numbers as Rainbow Sprinkles; one portion per sandwich like every topping).<br />In the Studio, 19 marshmallows (about 1 in 5 pastel pink, the rest cream) and 13 gummy bears in four jelly colours drop onto the slab one after another. Both kinds come from one Poisson-disc set, so each spreads evenly on its own and they never overlap when combined, and every piece is seated by a ray cast at the slab's real surface, so it sinks a little into the cream instead of floating. The top slice rests on the tallest piece. These stock and price numbers are a starting point: change them in Menu and MRP.

</td>
</tr>
</table>
</details>


<img src="./docs/readme/banner-03.svg" width="100%" alt="Section 3: The Features" />

## Features

### Storefront

<table>
<tr>
<td width="50%" valign="top">
<img src="./docs/readme/card-studio.svg" width="100%" alt="A sandwich preview stacked from layers beside bread, flavor and topping pickers" /><br />
<img src="./docs/readme/icon-studio.svg" width="22" height="22" align="absmiddle" alt="" />&nbsp; <b>Brread! Studio</b><br />
Pick a base, a flavor and toppings, and the preview updates live in 3D: drag to turn the sandwich a full 360°, zoom in on the crumb, or open the exploded view to see every layer. Ingredients unlock in order, so you can't build an invalid sandwich. On a phone the 3D preview sits first, with the step bar, signature combos and pickers below it, so a choice shows up without scrolling back. Every topping has its own hand-drawn icon (a sauce with drips, sprinkle rods, two marshmallows, a gummy bear) and the four drawn flavors (Neapolitan, Durian Musang King, Es Teler, Matcha) show a drawn swatch instead of a plain colour dot, in the pickers, the signature combos, the order summary, the cart, the 3D caption and the order status receipt. They come from one inline SVG sprite (`partials/ingredient-icons.blade.php`, no extra request) and are told apart by shape, not only by colour. Picking a topping plays a small move on its icon (the bear wobbles, the marshmallow squishes, the sprinkles jiggle, the sauce bends), switched off under `prefers-reduced-motion`.
</td>
<td width="50%" valign="top">
<img src="./docs/readme/card-cart.svg" width="100%" alt="A cart drawer with two sandwiches, quantity pickers and a total" /><br />
<img src="./docs/readme/icon-cart.svg" width="22" height="22" align="absmiddle" alt="" />&nbsp; <b>Cart and checkout</b><br />
The cart survives a page refresh. An order records the customer's name and phone number, and the server charges current prices even if the cart is older.
</td>
</tr>
</table>

**Home and About follow the menu.** The ingredient lists, the flavor, bread and topping counts, the "ways to build it" number, the footer blurb, the chips under the 3D sandwich on Home (one per active flavor, dressed like the richest signature combo that uses it) and the Signature combinations cards all come from the database through `app/Support/HomeMenu.php`. Add a flavor in Menu, hide a topping, or edit or reorder a combo, and the public pages change by themselves. A combo card shows the photo the admin uploaded for it (Menu, Signature combos, Add or Edit, Card photo, JPG, PNG or WebP up to 6 MB, kept in the database like review photos, with a Remove option). A combo without one gets a still of its own sandwich, with the right bread, flavor and toppings, drawn in the browser by the same 3D scene the Studio uses (one hidden scene, reused for all cards), and falls back to the flavor's picture when WebGL is not available. Vanilla and Strawberry are left off the public pages for now (the `HIDDEN_ON_PUBLIC_PAGES` list in `HomeMenu`): no hero chip, no signature card, no combo card on About, and the counts and ingredient lines on Home, About and the footer skip them. Menu, MRP, the builder and ordering are untouched, and emptying that list brings them back. The About cards follow the signature combos, one per combo (see "About follows the signature combos" below). If the menu cannot be read, the pages fall back to generic wording instead of failing.

**Prices and the first purchase follow the Simulasi HPP sheet.** `database/seeders/HppSimulationSeeder.php` runs once (it stops at a flag, so later edits in Menu and MRP stay). Selling prices add up like the sheet's Harga Jual: white bread Rp 3.000 (whole wheat Rp 4.000), Es Teler, Chocolate and Neapolitan Rp 7.000, Matcha and Durian Musang King Rp 9.000, Marshmallow Mini Rp 2.000 and Yupi Gummy Bear Mini Rp 3.000. That makes bread plus ice cream Rp 10.000 (Rp 12.000 for Matcha and Durian), and Rp 15.000 (Rp 17.000) with both of those toppings. MRP gets the opening stock of the first purchase as stock movements (5 of each of those flavors, 25 white bread, 25 marshmallow, 25 gummy bear, with reorder points to match). Accounting gets that purchase as expenses, Rp 317.050 of ingredients and packaging plus the Rp 120.000 Lion Star cooler box, and the eight placeholder expenses are removed. Vanilla, Strawberry, Whole Wheat's cost, Chocolate Sauce and Rainbow Sprinkles are not in the sheet, so their prices and stock are left as they were.

Six public pages: home (`/`), the builder (`/builder`), the full menu (`/menu`), the shop's contact details (`/contact`), the customer photo wall (`/reviews`) and a short privacy note (`/privacy`). The privacy note says what checkout collects and why, and the cart drawer links to it right under the name and phone fields. Every page carries its own description plus Open Graph tags, so a shared link shows the `public/img/social-preview.jpg` card in WhatsApp and similar apps. Checkout asks the customer to confirm the name and phone number they typed before the order is placed. The contact page shows the counter at Telkom University Jakarta, Kampus C Minangkabau (Jl. Minangkabau Barat No. 50, Setiabudi) on a live Google Map, with an Open in Google Maps link to the place and a Get directions link, and Instagram (`@brread.official`) replaces the old email address. Opening hours hang on a shop sign: a cream board on a string from a nail with a pink drip along its top, saying OPEN and "till 9:30 PM tonight"; after hours it flips to its chocolate side, CLOSED and when it is back (Jakarta time). Poking it makes it swing. The heritage photo on Home and About is a real ice cream uncle at his cart on Orchard Road (`public/img/marketing/heritage-uncle-hd.jpg`), replacing the generated one. The map uses the Google Maps Embed API when `GOOGLE_MAPS_API_KEY` is set and falls back to the keyless Google embed when it is empty, so it always shows. Create the key in Google Cloud, enable only the Maps Embed API, and restrict it to the site's domain by HTTP referrer, because an embed key is public by design (see `config/services.php`). A custom `/404` page matches the site's look instead of Laravel's default error screen, and the ingredient images were re-encoded to WebP (about 80% smaller) to keep the builder fast on mobile.

**Click sounds.** The customer pages play their sound effects through the Web Audio API (`resources/js/sfx.js`). Recorded sounds live in `public/audio/sfx/` (20 short mono mp3 files cut from Pixabay clips: spoon on a mug for toggles and tabs, a spoon on a plate for the cart quantity buttons, cracker crunches for menu cards, rice grains for toppings, scooping for ice cream, paper for swipes, chimes, a cash register and a sparkle for confirmations). Each one plays in place of the synthesized sound of the same name, and a missing file falls back to the synthesized version, which is built live like this. Every click is layered: a 2 to 6 ms noise transient, a short body with a fast pitch drop and a small ring for material. Bread is a soft thump, ice cream a scoop, toppings small spoon clinks, wafers and menu cards a crackly snap, and confirmations a clean bell. Pitch and level vary a little on every play, and the variant rotates so two clicks in a row never match. Hover is a very soft tick, never on touch screens and never with reduced motion (which turns everything else down by 40 percent). The mix runs through a master gain of 0.6, a highpass at 80 Hz, a presence boost at 3 kHz, a compressor and a limiter, and every recipe has a measured trim so the loudest click peaks near -10 dBFS and hover near -26 dBFS. In local or debug environments `/sfx-lab` lists every sound as a button, with a master slider, a play-8-times test, a small laptop speaker simulation, an offline level check and a copyable summary; it answers 404 in production.

### Order tracking

Once staff confirm an order the customer gets a private status link (`/order/status/<token>`). The page is styled as the paper ticket from an ice cream cart: flat colors, thick chocolate outlines like the logo, hard offset shadows and no blur or glow anywhere.

- **A queue ticket.** The order number is set huge on a perforated ticket, with a scrolling tape above it. A rubber stamp (Terkonfirmasi, Menunggu or Dibatalkan) slams onto the ticket, rings out and shakes it.
- **A stamp card.** Masuk, Dikonfirmasi and Siap Nikmati are three boxes that get stamped one after another. A pending order keeps a dashed box with a ticking hourglass and a ticket-machine counter that flips every second. A cancelled order gets a red stamp, a grey disc and a slumping sandwich over a spreading puddle.
- **A sandwich that builds itself.** The pink stub draws a Singapore style ice cream sandwich in one 3/4 view: a thick slab of ice cream lying flat inside ONE slice of bread folded in half like a book. The spine is on the left, the lower half sits under the slab, the upper half folds over the top and rests closed on it, and the front and the right end stay open so the slab pokes out of the bread. It is drawn in SVG from the order itself (`partials/order-folded-sandwich.blade.php`, styled by the `.fs*` rules in `resources/css/order-status.css`) with every point computed from one projection, so the faces always agree. Both halves share one toasted crust band that runs round the fold, with soft crumb from the cut-out photo of the bread that was picked (white or wheat, which also sets the crust colour); the slab uses the flavour that was picked and only the toppings that were ordered (chocolate sauce, sprinkles) are drawn on its top, front and end. It assembles in three beats: the slice lands flat on the disc, the slab drops onto it, and the top half swings over, then it squashes and throws comic impact lines. An order with several creations gets a tab per creation, the disc tilts with the pointer on desktop, and cancelled orders show it greyed out and slumping into a puddle. **Poke it.** Tapping, clicking or pressing Enter or Space on the sandwich (the stage is keyboard focusable, with a dashed focus ring) runs a ~900ms sequence: it squashes down, the top half flips open like a book lid while the slab bounces up so the texture shows, sprinkles hop or the sauce wobbles (a soft wobble when there are no toppings), the existing impact rays fire, then the lid closes with a squash and settle, plus paper confetti. A tap during the sequence restarts it cleanly, and pointer tilt pauses while it runs. Three quick taps in a row (the count resets after 2 seconds) also pop a comic speech bubble above it with a short Indonesian line picked to fit the order state; only one bubble exists at a time and it fades after about 1.6s. Cancelled orders get the flip but no confetti and no bubble. With reduced motion on, and in the small copy inside the review popup, only the final pose is shown (a poke then gives just a brief highlight, no flip and no confetti; the bubble still appears, without animation).
- **A thermal receipt.** Rincian Belanja prints itself out of a slot when it scrolls into view, with dotted-leader rows per ingredient, a double-ruled total that counts up and a Code 39 barcode of the order number.
- **A printable receipt.** Cetak Struk swaps the page for a one-page A4 receipt in the same monospace style: logo, status stamp, every ingredient with its own price, total, a barcode that scans as Code 39, the rating if the order was reviewed, and the shop's Instagram. The barcode is drawn by `app/Support/Code39.php` as inline SVG, so there is no image library and no network call.
- **A review slip that celebrates.** Each star pick stamps in with comic lines and a mood label. Pressing Kirim Ulasan opens a popup: the card slams down, a big MAKASIH stamp hits it with ripples, the stars stamp in one by one and flat paper confetti shoots from the corners. The form posts in the background and the server answers JSON (200 saved, 422 invalid, 409 already reviewed, 403 cancelled); if the request fails the plain form post runs instead and the popup opens on the next page load. A review is still written once and never replaced.
- **A photo with the review.** Under the text box a dashed slot takes one photo of the sandwich (JPG, PNG or WebP). The browser scales it to 1600 px and re-saves it as JPEG before sending (phone photos are big, and drawing it on a canvas drops the EXIF location and keeps it upright), then it shows as a taped polaroid with an x to remove it. A photo never goes out alone: with a photo the review needs at least 10 characters, the send button stays off and a yellow note says why until it has them, and the server enforces the same rule (`review_text` is `required_with:photo`). The server decodes the picture with GD, scales it to at most 1280 px and stores it re-encoded as WebP in the `review_photos` table (base64 in the database, because the app's own disk on Railway is wiped on every deploy); `/reviews/photo/{id}` serves it with a one year cache. Sending is limited to 10 tries a minute per address.
- **Selesai, the last step.** After Siap Diambil an order can be closed (`completed`, with `completed_at`). Staff press Selesai in the Orders list (a green check button on a ready order, a Selesai tab and a teal badge); the same button is never shown for an order that is not ready yet, and a finished order can no longer be cancelled. The customer can close it too from the tracking link, but only after a rating (stars) and a comment: the photo stays optional. On a ready order the review form turns into Kirim Ulasan & Selesaikan Pesanan (the comment becomes required, 3 characters, 10 with a photo) and saves the review and the status together; an order that already has a full review shows a single Selesaikan Pesanan button (`POST /order/status/{token}/complete`), and a review that has stars but no words asks for the comment first. The server enforces all of it: no review means no finishing, an order that is not ready answers 409, and signed-in staff can only look. Migration `2026_11_26_180000_add_completed_status_to_orders` adds the column, teaches the PostgreSQL status CHECK the new value and closes the ready orders of Irgi and Fadking, so run `php artisan migrate` on Railway. Every review keeps feeding the public pages: photo reviews show newest first as polaroids on Home (three), words-only reviews sit under them, and whatever does not fit on Home is on the "View more customer photos" page (`/reviews`).
- **A review added by hand.** Fadking asked for a review of his own order, so migration `2026_11_26_190000_add_fadking_review` saves 5 stars, his words and the photo of him with the box (`database/data/fadking-review.webp`, kept as base64 in `review_photos` like any other review photo) on his latest order. It shows on Home and `/reviews` as a normal photo review; the superadmin can hide it from Reviews in the panel. Migration `2026_11_26_200000_add_irgi_review_photo` does the same for Irgi: his review keeps its words and gains the photo (`database/data/irgi-review.webp`), so it moves from the order slips to the polaroids.
- **Staff only look.** Staff and the superadmin can open a customer's status page from the panel, but signed in they see a locked "Mode lihat saja" slip instead of the form, and the server refuses a review from any signed-in account (403), so nobody on the team can rate an order for the customer.

Every animation uses only `transform` and `opacity` (the confetti is one canvas), and `prefers-reduced-motion` keeps every state but drops the movement and the confetti. The icons inside the ticket, receipt and popup are inline SVG, and their two fonts (Bagel Fat One and Space Mono) are self-hosted through `@fontsource`, so those parts do not depend on Google Fonts. The styles live in `resources/css/order-status.css` and the behavior in `resources/js/order-fx.js`.

### Customer reviews on the site

Reviews from the order pages now show on the public site (`app/Support/ReviewFeed.php`), with the customer's first name and last initial only, never the phone number. On Home, "Made by our customers" shows the three newest reviews that came with a photo as polaroids (only real customer photos: the old demo polaroids of M. Jordan, Rizky S. and J. Targaryen were hardcoded fillers that could not be deleted from the panel, so they are gone; with fewer than three photo reviews the free spots show empty dashed frames that invite the next customer to add a photo), and the newest reviews with words only sit under them as little order slips. "View more customer photos" opens `/reviews`, the 30 newest photo reviews in a loose polaroid wall plus the newest words-only reviews. On Contact, "fresh off the counter" is a pile of polaroids of the signature combos (the card photos uploaded in Menu, Signature combos, captioned with the combo name; a combo without a photo uses its flavor picture only when none has one, at most six, and customer photos no longer go in this pile): drag the top one off and let go, flick it, tap it or press the right arrow, and it sails off and tucks in at the back; the left arrow brings the last one back.

### Staff portal

Every module opens with the same header (`resources/views/components/staff/page-header.blade.php`): an icon tile, the page title, a one-line description and, where it helps, a back link or an action button. Confirmations such as cancelling an order or removing an expense use an in-page dialog instead of the browser's own popup.

<table>
<tr>
<td width="50%" valign="top">
<img src="./docs/readme/card-mrp.svg" width="100%" alt="Stock levels per ingredient with a reorder line and one low-stock alert" /><br />
<img src="./docs/readme/icon-mrp.svg" width="22" height="22" align="absmiddle" alt="" />&nbsp; <b>MRP, ingredient stock</b><br />
Stock levels, reorder points and low-stock alerts for every ingredient. Restock or correct a count with a note. A restock cost becomes an expense in Accounting, and every change is kept in a movement history.
</td>
<td width="50%" valign="top">
<img src="./docs/readme/card-hr.svg" width="100%" alt="Six employees, three on duty, and a rotation of three-day shifts" /><br />
<img src="./docs/readme/icon-hr.svg" width="22" height="22" align="absmiddle" alt="" />&nbsp; <b>HR, people and duty rotation</b><br />
Add, edit and deactivate employees. A fixed rotation puts 3 active employees on duty for 3 days at a time and wraps around the list, so adding or reordering staff reshapes the schedule immediately. The seeded team is Rizky Sandi Pratama (Ketua) and eight members, nine people in all, which makes three duty teams of three. A migration swaps the early placeholder crew for this roster on existing databases and leaves anyone added by hand after them.
</td>
</tr>
<tr>
<td width="50%" valign="top">
<img src="./docs/readme/card-accounting.svg" width="100%" alt="A ledger of money in and money out with a closing balance" /><br />
<img src="./docs/readme/icon-accounting.svg" width="22" height="22" align="absmiddle" alt="" />&nbsp; <b>Accounting, cash flow</b><br />
Income arrives from orders, and staff log expenses by category. Choose a date range to see the opening balance, income, expenses and closing balance, then export the report and ledger to Excel.
</td>
<td width="50%" valign="top">
<img src="./docs/readme/card-sales.svg" width="100%" alt="A weekly bar chart and a ranking of the best sellers" /><br />
<img src="./docs/readme/icon-sales.svg" width="22" height="22" align="absmiddle" alt="" />&nbsp; <b>Sales, what sells</b><br />
Best-selling combinations, rankings for breads, flavors and toppings (including the ones that never sold), trends by day, week or month against the previous period, and the busiest days and hours. Admin only.
</td>
</tr>
<tr>
<td width="50%" valign="top">
<img src="./docs/readme/card-menu.svg" width="100%" alt="A menu list with a bread, an ice cream flavor and a topping, each with an editable price" /><br />
<img src="./docs/readme/icon-menu.svg" width="22" height="22" align="absmiddle" alt="" />&nbsp; <b>Menu &amp; Prices, what customers can pick</b><br />
Add a new bread, ice cream flavor or topping, edit its name, color and price, hide it from the builder or delete it if nobody ever ordered it. A price change only affects orders placed after it. Admin only.
</td>
<td width="50%" valign="top"></td>
</tr>
</table>

<img src="./docs/readme/banner-04.svg" width="100%" alt="Section 4: The Checkout" />

## What happens at checkout

<img src="./docs/readme/checkout-flow.svg" width="100%" alt="Checkout in six steps: check out, lock rows, check the cart, save the order, deduct stock, update reports" />

The ingredient rows stay locked for the whole database transaction, so two customers racing for the last unit can't both get it. If an ingredient runs short, the customer sees how many are left. The order endpoint accepts 30 requests per minute per IP address, and the login forms accept 10 attempts per minute per username and IP address.

<img src="./docs/readme/banner-05.svg" width="100%" alt="Section 5: The Staff Manual" />

## Staff manual

### Sign in

| Portal | Address | Accounts |
|---|---|---|
| Staff | `/staff` | `staffmrp` (MRP), `staffhr` (HR), `staffacc` (Accounting) |
| Superadmin | `/superadmin` | `superadmin` |

Staff and admins use separate login pages, and an account only works on its own page. The seeded staff passwords are in [`docs/STAFF_LOGIN_GUIDE.md`](./docs/STAFF_LOGIN_GUIDE.md), and the admin password comes from the maintainer.

On `/superadmin`, a one-click admin login appears only when `APP_ENV=local` **and** the page is opened on `localhost` or `127.0.0.1`. A deployed copy never shows it, whatever the environment says, because anyone who could open the page would become an admin. The password is no longer sent to the browser.

**Superadmin account.** The admin account is named `superadmin`. A migration renames the old `admin` row in place on the first deploy, so its password and history carry over, and `ADMIN_PASSWORD` stays the variable that sets it (`SUPERADMIN_PASSWORD` works too and wins if both exist).

**Passwords in production.** The seeder runs on every deploy. It creates the four accounts if they are missing and leaves existing ones alone, so a changed password survives. To set or rotate them, define one variable per account in the host's variables: `ADMIN_PASSWORD`, `STAFFMRP_PASSWORD`, `STAFFHR_PASSWORD` and `STAFFACC_PASSWORD`; the next deploy applies them. `STAFF_PASSWORD` still works as a shared fallback for any staff account that has no variable of its own. If an account has no password variable in production, new accounts get a random password printed once in the deploy log. The documented defaults only apply to local environments.

**Sign-in check.** Both sign-in forms show a CAPTCHA image: five bent, tilted letters spread well apart, drawn on the server (`app/Support/LoginCaptcha.php`, PHP's GD library and the free DejaVu Sans Bold font in `resources/fonts/`) with a wave distortion and noise lines. The letters are never in the page. Only the image is sent, the answer stays in the session, and the form field is checked before the password, so a wrong answer reveals nothing about the credentials and a script gets no password feedback. The first attempt uses the code up, so a solved image cannot be replayed, and the refresh button next to the image (or a reload) draws a new one. The session keeps the last three codes drawn, so a second tab or a quick double refresh still accepts the letters on screen, and one attempt throws all three away. The page's image and the form's refresh binding share one URL, so opening the form loads a single image instead of two that race for the session. Typing is not case sensitive, and letters that look alike (I, L, O, 0, 1) are never used. It is on by default and `LOGIN_CAPTCHA=false` turns it off for local work; the test suite disables it except in its own tests. It stops simple scripts and works beside the rate limits below, but it is not a replacement for a service such as Cloudflare Turnstile if the site ever faces determined bots, and it has no audio option for screen reader users. The password field has an eye button on its right edge that shows or hides what was typed (it is a real button with a changing "Show password" / "Hide password" label for screen readers). Because the field is pale on the dark page, the button is a pink chip with a dark outline and a dark icon that flips to a dark chip with a white icon while the text is showing, and it turns blood red with the rest of the page in the broken theme.

**Which address is yours.** The app sits behind Railway's proxy, so it reads the visitor's address from forwarded headers, and a visitor can write those too: Laravel would take the first `X-Forwarded-For` entry, which would let anyone pick the address the rate limits, the lockdown, the IP blocks and the security log see. Railway's edge sets `X-Real-IP` to the address it actually saw and overwrites any copy the visitor sends, while it appends its own edge address (a public IP in Singapore) to the end of `X-Forwarded-For`. `TrustOnlyTheProxyHop` uses `X-Real-IP` when it is there and otherwise the right-most public address of the chain, before anything reads the header (`app/Http/Middleware/TrustOnlyTheProxyHop.php`, `tests/Feature/ForwardedAddressTest.php`).

**Which sign-in page after a timeout.** A signed-out visitor who opens any protected page is always sent to the `/staff` form, whoever they were. `/superadmin` is never named by a redirect, a link, an error page or a sign-in message: signing in on `/staff` with the admin's credentials gets the same plain "These credentials do not match our records." as a wrong password. The only place that sends anyone to `/superadmin` is the sign-out of a signed-in admin. The small `portal` cookie from earlier versions is still written but no longer read.

**Wrong password, a terminal talks back.** Someone guessing passwords by hand on `/staff` or `/superadmin` gets a joke that escalates over four misses (`app/Support/LoginPrank.php` on the server, `resources/js/prank.js` in the browser). The text is in Indonesian. Miss 1 and 2 pop up a small terminal next to the form with the "fahh" sound from `public/audio/prank-fahh.mp3`. The terminals of miss 1 and 2 are ice cream sandwiches (the windows over the Kewer video keep the dark lockdown look, see below): the title bar is a toasted slice of bread with air holes and sprinkles for window buttons, the text sits in strawberry cream with sprinkles scattered over it, and a second slice of bread closes it below. It can be dragged anywhere by either slice (mouse, pen or touch), and every letter it types is a hacker keyboard clack (synthesized, with a digital blip now and then). Miss 1 (`brread@counter`) says "Pencet sekali lagi wak kalo hoki kamu dapet ayam bakar". Miss 2 (`cari_ayam`) shows a progress bar, says "yahh ayam nya kabur.. coba tebak lagi deh passwordnya kali aja bener" and suggests "coba admin12345678 dehh". Both windows stay on screen (only their x closes them) until miss 3 takes over. Miss 3 is not a window: the screen drops into a red trace with scanlines and static over a low beating drone, a crosshair hunts around under a rising swell and a stream of data blips, locks on ("target terkunci") with the recorded impact from `public/audio/lockdown-hit.mp3` and a heartbeat, the caller's real IP decodes digit by digit in the lockdown's split-colour Impact, their city and country slam in below in its dark blood-red serif that keeps glitching, and a message types out key by key with a keyboard click for every letter over a dial-up style burst and breathy noise: "yey selamat kita dapet IP kamu, ternyata kamu orang <city>...", ending on a low siren. There is no "fahh" here, the sound is all hacker horror and every sound except the impact is synthesized. After the trace the whole sign-in page shifts to a broken red theme for the last try, while every field and the button still work: the ice cream drip at the top is gone, the sprinkle wallpaper becomes a red grid that jumps and pulses under a dark vignette, the logo, labels, fields and button turn blood red, the header is warped by a moving displacement filter and tears sideways, the card is tilted, gently warped and split into dark and bright red edges, a red ghost copy of it jumps around in torn bands, the whole page flickers and slips, labels, title and button text keep re-corrupting into stacked glitch marks or junk characters, dead pixels and broken blocks pop up across the screen, and a rolling scanline layer covers it all. A reload keeps it broken, because the server remembers the three misses. A glitchy horror bed plays under the broken form (a detuned sub drone, a thin whine and random stuttering static, bit-crushed blips, dropouts and thuds, all synthesized; after a reload it starts on the first click or key press) and stops when miss 4 begins. Getting the password right on that last try plays the victory fanfare in `public/audio/prank-fanfare.mp3`, winds the glitch down over about two seconds, then a sheet of melting strawberry (the same one that wipes the shop's entry intro) drips down over the screen and moves on, leaving a cream Brread "ACCESS GRANTED" screen: the sandwich from the intro drops together piece by piece, sprinkles burst out of it, the letters bounce in, it greets the user by name and a strawberry loading bar fills. A second strawberry sheet then melts down over it and the browser goes on to the menu, where the lockdown guard lays the same pink over the first frame and lets it melt on down, so the whole way from the broken form to the menu has no hard cut. A normal sign-in on a page that never broke skips all of this. Miss 4 is the punishment, and it is not a small window: the whole screen is taken over by a black console under a heavy impact, static, a drone, key clicks, data chirps and a dial-up burst. It types out what the page can tell about them (their IP, place, network provider, system, browser, screen size and time zone), "copies" their login history with a progress bar, "sends a report to the admin", then slams "KAMU YANG MINTA." with a siren and a rising swell, shows the lock time for their IP and counts 3, 2, 1 over heartbeats, with a vignette that closes in all the way. Everything is dark red on black and nothing flashes bright. Then it cuts to the Kewer Kewer video (`public/video/prank-kewer.mp4`) on a loop with sound, in the same red theme, with a "sign-in locked" countdown on top. Sign-in is paused for that address on the server: 1 minute the first time, 3 the second, then 5 minutes at most, and even the right password is refused until the time is up. A reload during the pause comes straight back to the red page and the video (silent until the first click, since browsers block sound without one), and it counts as an escape attempt too: typing another address, the browser's reload button and its Back button each get their own terminal and noise when the page comes back, and a correct sign-in clears the count. While the pause lasts there is no way out of that view: the video has no close button, only "Back to Brread!", and that button, every link on the page, the browser Back button (the history is padded with extra entries), Alt+Left, F5, Ctrl+R and the right-click menu are all refused. Each try opens an `escape.sh` terminal that makes fun of it with a noise meant to be unbearable that gets worse every time (a game show buzzer, an error ding and a stuttering "fahh" at random pitch from either side of the head, then a clown horn, Sans laughing, and finally a slammed boom with a siren), the video tears in dark colours, the screen shakes harder every time, and a crowd of small windows ("no_escape.exe", "ayam_bakar.exe", "kapok.sh") appears on top, up to 16 at once, where closing one opens two more; every fourth try slams "KAPOK?" over the video with a siren. Even if nobody tries to leave, something creepy fades over the video every 7 to 13 seconds ("kami lihat kamu.", "<city> ga jauh kok.", "kapok belom?") with a random nuisance sound. A Windows 11 notification in dark theme (a shield, "Windows Security", "Turn on virus protection", "Virus protection is turned off. Tap or click to turn on Microsoft Defender Antivirus." and a Dismiss button) slides in at the bottom right about 6 seconds into the video with the Windows notification sound from `public/audio/prank-winnotify.mp3`, and again every half minute or so. Nothing on it closes it (the x, the three dots, the button and the text only make it wobble), it leaves by itself after exactly 15 seconds. The page also asks the browser for fullscreen on every click and key press (a browser only allows that inside one, and holding Esc leaves fullscreen but the next click goes back in; Esc itself is claimed with the keyboard lock where the browser supports it). Six tries to leave within 15 seconds (Back to Brread!, the browser Back button, F5, Ctrl+R, links) bring a Windows blue screen over everything for 10 seconds: the first 10 seconds of `public/video/prank-bsod.mp4`, with the Windows XP critical error sound from `public/audio/prank-xperror.mp3`, no cursor, the keyboard blocked and the Kewer music stopped dead (nothing restarts it, not even the keep-it-playing timer). Then the blue screen cracks from one point like glass under a huge "PRENGGG!" with a synthesized glass-breaking sound and falls away in triangular shards, while the Kewer video starts again from zero behind them. The windows and terminals are gone, "lagian lu iseng sih nambah kan waktunya" slams over the video, and the pause is set to at least 2 minutes from that moment (a longer remaining pause is kept). The browser remembers that longer pause, so even after the server's own pause is over a reload goes back to the video until the clock runs out. The sound effects wake the browser's audio again on every key press and click, so they keep playing after a reload. A website cannot block the browser's own reload button, closing the tab, or another browser, so those are the limits: reloading just lands on the same paused page and video again (there is no "Leave site?" prompt to click through), and the video's sound is kept on, since a mute or volume change on the video is undone and the media keys cannot pause it (the browser's own tab mute and the system volume are out of a website's reach). The pause also follows the browser around the shop: it is remembered in the browser's storage, so typing `/` or any other address, in this tab or a new one, sends it straight back to the sign-in page that set it off, and a page that opens with no pause on the server forgets it (unless a blue screen made the browser's pause longer than the server's). The two ways out are closing the tab or sitting through the video until the countdown ends, when the trap lets go and the page goes back to normal. Misses are remembered for 30 minutes and pauses for a day, per address. A wrong captcha does not count. Scripts that keep hammering during the pause still run into the rate limits and the lockdown screen below. `LOGIN_PRANK=false` turns it off, and `prefers-reduced-motion` gets the same text without the pops, the flicker, the shaking and the growing.

**A right password gets a quick welcome.** A correct sign-in on a page that never broke (`/staff` and `/superadmin` share the `staffLogin` component) plays a short version of the cream "ACCESS GRANTED" screen before the redirect: title letters, "welcome back, <username>", a loading bar and two status lines, about 1.9 seconds in all (`quickSuccess()` in `resources/js/prank.js`). It has no melting sheets and no sound, and nothing waits for audio. The browser is sent on when the scene ends or after a hard 3 second cap, whichever comes first, never twice; the destination is prefetched meanwhile, the Sign in button stays disabled, and if `prank.js` fails to load it is a plain redirect. With reduced motion it is the same text fading in for about 0.6 seconds. The one-click quick login for the admin is a plain form post and keeps its direct redirect. Both versions of the scene (this one and the long one after four tries) now draw the same sandwich as the order status page: one slice of bread folded round a flat slab of ice cream, cloned from a `<template id="granted-sandwich">` that the sign-in page renders from `partials/order-folded-sandwich.blade.php`, and it builds itself during the scene.

**Arrow keys on the sign-in form.** ArrowDown and ArrowUp move between username, password, the captcha box, "Keep me signed in", Sign in and the back link (the eye and refresh buttons count as part of their neighbours). ArrowLeft and ArrowRight stay caret keys inside the text boxes and, on buttons, the checkbox and the link, step to the previous or next control. Tab and Shift+Tab are untouched, and nothing happens while the form is locked, busy, or taken over by the lockdown or a prank scene, or when a modifier key is held. When focus moves (arrows, Tab or a click) one pink ring slides from the old control to the new one in about 220ms with a small scale nudge on the new box, then hands over to the normal focus ring; with reduced motion focus just moves. The listener is delegated on the page root and removed when the component is destroyed (`setupKeyboard()` in `resources/js/app.js`).

**Lockdown screen.** When someone hammers the sign-in forms, the form glitches (RGB split, sliced screen, scanlines) with a synthesized static burst, then their screen is taken over for about five seconds: red code pours down behind an "UNAUTHORIZED ACCESS" panel that types out a trace of their address, place, network, browser and the username they tried, "WE HAVE YOU." slams in with the recorded impact from `public/audio/lockdown-hit.mp3`, and the screen switches off like an old monitor to reveal the locked page. All of it is in English. The header "behind the counter / Superadmin" becomes "welcome," followed by the username they typed (cut at 22 characters, and kept with the lock so a reload still greets them by it), with their browser, system and approximate place underneath. Browsers never reveal the computer's account name or the Chrome profile name to a website, so the typed username is the closest thing; with none typed the page falls back to their system ("Windows user"). The card shows a banner that keeps changing ("TOO MANY ATTEMPTS. WE KNOW. SIGN-IN HALTED.", "WE SEE YOU, <name>.", "IT'S RIGHT BEHIND YOU."), disabled fields and "SYSTEM LOCKED" with a countdown, while the page around it plays the music from `public/audio/lockdown.mp3` with no way to mute it, adds a heartbeat that speeds up over time, closes in with darkness that tightens on every beat, fills slowly with blood from the bottom, keeps blood dripping from the top, opens red eyes in the dark that follow the cursor, slams bloody hand prints onto the screen, spells huge words letter by letter behind the card ("I CAN SEE YOU", "<city> IS NOT FAR", "THERE IS NO WAY OUT") with a breath in one ear, rots the form labels into corrupted text for a moment, rolls a VHS tracking band down the screen, cycles the tab title ("I SEE YOU", their IP, "DON'T LEAVE") and shows a tall figure that steps closer every few seconds. With no warning and no build-up, while the music is still playing, its face slams into the glass on top of everything: at a random moment after the figure gets close, at random times on its own (the first one 14 to 30 seconds in, then every 28 to 75 seconds), and now and then when a pop-up window is closed. It covers everything, pop-up windows included, twitching in red and cyan with white and red strobe frames, a rising swell, the recorded impact and a distorted, many-voiced shriek while the music drops away. When the face is gone every open pop-up window tumbles off the bottom of the screen, and three seconds later they all pour back in. A red glow and small shakes follow the low end of the music through the Web Audio analyser. It also reacts: a click leaves a blood splatter, a key press crackles and the banner says "STOP TYPING.", moving the mouse toward the tab bar brings hands and "WHERE ARE YOU GOING?", switching away and back brings "YOU CAME BACK." and the face, the page goes full screen when the browser allows it and, in Chrome, locks the Esc key so a tap does nothing and it has to be held down (the browser's own "To exit full screen" notice cannot be hidden by any website), leaving full screen counts as an escape attempt and the next click puts it back, right-click is refused, docked developer tools bring "CLOSE THE CONSOLE.", the volume-down and mute keys bring "TURNING US DOWN WON'T HELP" on keyboards that pass them to the browser (the volume slider and a muted tab cannot be seen by any website), every way out counts as an escape attempt and opens a crowd of pop-up windows ("no_escape.exe", "YOU CAN'T GO BACK.", "escape attempt 3 of 10") whose OK, Cancel and close buttons each open two more: Back, F5 and Ctrl+R (swallowed), the browser's reload button and a Back that slips past the history trap. The lock is kept in the browser's storage too, so a reload, or opening any page of the shop in any tab, lands straight back on the locked page with the attempt counted, and the eleventh attempt finally lets go onto a 404 page, and the "Back to Brread!" link is greyed out and unclickable. Red system log lines type down both sides with the caller's real IP, browser and username, and one keeps counting how long they have been watched, and a toast says "Your IP address has been recorded. Do not try again." When the countdown ends the page reloads as the normal form. Nothing flashes bright: every flicker is dark on dark and slower than three a second, and the face is a dark shape. Two things trigger it (and both lock the address in the cache, so a reload stays locked): hitting any of the sign-in rate limits, and a username that carries an attack payload (quotes, `--`, `<script>`, `../`, `union select`, or more than 100 characters). A payload locks that address out of both sign-in pages for ten minutes through the cache, even with correct credentials, and every trigger writes a `security.lockdown` warning with the IP, path and user agent to the log, so the "recorded" line is true (`app/Support/Lockdown.php`, `app/Http/Middleware/LoginLockdown.php`). Ordinary typos and wrong passwords never trigger it, they only show an inline error. The form posts through `fetch` so the page stays open and the browser allows the sound; a page that opens already locked starts the sound on the first click or key press. With scripts off it still works as a normal form and the server answers with the same page already locked. The effects load on demand from `resources/js/lockdown.js` and every sound except the music is synthesized with the Web Audio API. With `prefers-reduced-motion` the page shows a still version with the music and without the glitch, the shakes, the hands and the face. A background photo can be added at `public/img/lockdown-bg.jpg`. To watch it without locking anyone out, sign in as the superadmin and open the unlisted address `/x7f-q9z/0x2e-lck_n0/dXJ0` (change it with `LOCKDOWN_PREVIEW_PATH`); the first click plays everything, and nothing is locked or logged. The preview's trap only lives in that browser tab, so close the tab to get out early. The address is linked from nowhere and answers 404 to guests and staff, so it gives nothing away. This is a deterrent and a bit of theatre, the real protection stays the rate limits, the captcha and the headers.

**Admin honeypot.** The superadmin sign-in exists only at `/superadmin` (GET and POST); `/admin` no longer redirects there. A guest who goes looking for an admin panel at `/admin`, `/administrator`, `/wp-admin`, `/login`, `/dashboard`, `/panel`, `/cpanel`, `/phpmyadmin` or `/backend` (and any sub-path of them) is held for 60 seconds in two phases: a cinematic camera feed of 30 seconds (`HORROR_SECONDS`, default 30), then the Kewer scene for 30 seconds (`KEWER_SECONDS`, default 30). The code is `app/Support/HoneypotTrap.php`, `app/Http/Controllers/HoneypotController.php`, `app/Http/Middleware/TrapHoneypotVisitors.php`, `resources/views/honeypot/trap.blade.php`, `resources/js/honeypot.js` and `resources/css/honeypot.css`. The server is the clock: it stores the start time per IP address in the cache (its own keys, apart from the 1, 3 and 5 minute wrong-password ladder) and hands the page the elapsed seconds, so a refresh, a new tab, another address of the shop or coming back later resumes on the same master timeline (still in the camera feed before second 30, straight into Kewer after it) and never restarts or replays phase A. While the hold runs, every page of the shop and every unknown address redirects a guest to the trap, and only the trap page and its media load, with no link back. Signed-in users are never held. When the 60 seconds are over the hold is cleared and the browser goes to Home, not to `/superadmin`; the address is then left alone for two more minutes so Back cannot restart it. The hit is logged like the lockdown (a `security.lockdown` warning and a `security_events` row with the reason "Admin honeypot", merged within a minute); a hold starts once per address per window, which is also the throttle against abuse. `HONEYPOT_TRAP=false` turns the trap off (the addresses then answer 404; the test suite switches it off). None of these addresses is a `Route::redirect` (a cached 301 would send a visitor away without ever reaching the trap), every honeypot answer, including the 303 that sends a held visitor back, carries `Cache-Control: no-store`, and `HoneypotTrap::PATHS` is the single list the routes and the middleware share. For repeated testing, `?replay=1` on a trap address ignores the two minute grace period and starts a fresh hold; it works only when `APP_ENV` is not `production`, and is ignored there. For checking frames, `?replay=1&seek=<second>` (also never in production) freezes the cutscene at that second, and only then the page exposes `window.__hp` with `seek(second)`, `face()`, `sample(x, y, w, h)` (the average brightness of the owner's own pixels in a screen rectangle) and `feet()` (where both boots are on screen and on the floor).

Phase A is one continuous 30 second shot on a night security camera, "BRREAD! COLD ROOM 03 / CAM 3", built from real art plates in `public/img/honeypot/` (about 1.4 MB of images in total, optimized WebP, one 640 KB cue track and about 150 KB of sound effects, well under the 6 MB budget): `room-closed`, `room-open`, `light-spill`, `fog`, `foreground-pipes`, `character-fullbody` (the standing cutout of the owner, kept as the fallback), `walk-atlas` (30 walk frames, rigged from the cutout), `door-atlas` and `dust-atlas` (the door and its dust), `room-open-nodoor`, `egg-sandwich` and `egg-sandwich-lit` (the sandwich on the left shelf), `aim-pose` (the whole plate), `aim-clean` and `aim-gun` (the same plate without the pistol, and the pistol as its own layer), `muzzle-flash` (with a real alpha channel taken from its brightness, and drawn with screen blending, so it never leaves a dark box) and `glass-crack`, plus `walk-atlas-dark` (the backlit walk). The scripts that build them are `scripts/build_honeypot_walk.py` (needs `opencv-python-headless`; it writes both walk atlases), `scripts/build_honeypot_aim.py`, `scripts/build_honeypot_flash.py`, `scripts/build_honeypot_door.py` and `scripts/build_honeypot_egg.py`. The beats: black and a camera boot with static, REC, a real local time stamp and one buzz (0 to 2.5 s); the closed, near-black room with a weak teal bulb, the egg sandwich on the left shelf with a thin cold rim, a drip, then one heavy thud behind the door and a thin red line flickering around the frame (2.5 to 7 s); the door swings open frame by frame (a knock around 5.4 s, the latch from 6.6 to 7.0, a swing from 7.0 to 9.6 with one stuck moment, then the stopper impact with a two frame rebound, a thud, a puff of dust and 3 px of camera shake), red light floods in through haze and god rays, the owner appears in the doorway as a hard silhouette and the HUD flips to "INTRUDER DETECTED" (7 to 10 s); a slow dolly-in while he walks in two strides of three weighted steps, each stride easing in and out on a cubic, one full stop in total silence around 13 s with a subtle head turn, a 250 ms settle at each mark and the cloak overshooting a little as he stops (9.5 to 16 s); the first line, `Mana Mungkin Seorang "Vassell Enha"`, in a horror game text box (a dark glass panel with a double bone frame and a red inner glow, a "VASSELL ENHA" name plate on its top edge, the line typed one letter every 28 ms in Crimson Pro with the name in blood red italics, a blinking red arrow once the line is complete; it sits about 9 percent of the screen above the bottom edge so a browser bar or a taskbar never cuts it) (16.1 to 19.6 s); a silent push-in with a drip and a focus pull (19.6 to 22.4 s); a match cut to the aim plate (the plate starts as small as his head is on screen, locked on the face, and grows to full size in 550 ms with a rack focus, then pushes in from 1 to 1.12), the red light in his eyes igniting 150 ms before the face is fully there and the key light ramping up over about a second, no flash (22.4 to 23.6 s); the pistol rising from below the frame, slow and heavy, over 750 ms on an arc, turning about the wrist and growing as it nears the lens, with one small overshoot and a vertical motion blur on the pistol itself while it is fast (three steps of an SVG blur; the dark trailing copies it used to have showed as a black ghost on the chest and are gone) (23.6 to 24.35 s); the pistol held on the lens while the second line, `Membiarkan Amatiran Seperti Anda Memasuki Panel Admin.`, types into the same text box (24.45 s), which the shot cuts off with no fade; 400 ms of held breath with the music silent, then in the last 150 ms the red eyes swell, the key light closes in on the face and the vignette tightens (to 26.6 s); the shot, one local muzzle flash on the bore for 2 to 3 frames, a hard gunshot with a long reverb tail that ducks every other sound, a recoil of the camera and plate of 6 px that springs back, and ringing ears after it (two close sines around 3.5 kHz for about a second, falling away) while the other sounds stay low (26.6 s); the camera dies: the glass cracks 60 ms after the shot, growing out of the muzzle point in 180 ms through a feathered radial mask (26.6 s); the picture breaks for 800 ms with a tear, a red and cyan split, a roll, a flickering "CAM 3  NO SIGNAL" and the first snow, a rolling tracking band and a tape "PLAY" mark (26.8 to 27.6 s, at most three bright flashes a second); DISCONNECTED as a thriller title card with a zap over the dead tape (27.6 to 28.9 s): the picture freezes into a cold grey and only the red of his eyes survives, two thin red rules draw out from the centre, the word in Cinzel with wide tracking lights up letter by letter out of order with one flicker each, then holds while now and then a letter dies for a frame; the small line "CAM 3 / COLD ROOM 03 / SIGNAL LOST" fades in under it. Under all of it runs the analog horror layer: the face behind the cracked glass keeps losing the picture and finding it again (a hard cut every 300 ms, never fully black so the pistol stays readable), a field of snow (a hash of position and frame, drawn at 15 fps on a canvas a quarter of the screen, a sixth on small devices) swells under a climbing tracking band, noisy head switching rows at the bottom and short white dropout streaks, a tape "TRACKING" mark blinks at the top left with "SP  CH 03" at the bottom, and a synthesized tape hiss with a mains hum and a sagging tone runs from the cut to the power-off; the tube loses power, scaleY to a line then scaleX to a dot with a falling whine, and DISCONNECTED shrinks with the screen because it lives inside it (28.9 to 29.4 s); black and one low thud (29.4 to 30 s), then a hard cut into phase B. Reduced motion: no shake or glitch, the text box types without motion, DISCONNECTED fades in over 200 ms and holds, and the power-off is a 300 ms fade to black. The beat times are all constants in the `T` table of `resources/js/honeypot.js` and are scaled by `HONEYPOT_HORROR_SECONDS / 30`, so a seek at any second (for example 28.2 s) shows exactly that frame.

The barrel safe zone: from `aim-pose.webp` the slide and the muzzle plus a 20 percent margin are turned into a box in screen pixels in `layout()` (grown for the 1.15 push-in and padded for the recoil, recomputed on every resize or orientation change and written to `data-zone` on `#hz`). From 0.2 s before the pistol rises to the end of the shot nothing that has to be read may enter it: the text box with the second line is moved by the guard to a slot that clears it (the top on wide screens) and vanishes at the shot; a runtime guard measures the HUD pieces and the dialogue card against the zone, hides a HUD piece that would touch it and moves the card to the top slot or the very bottom instead of overlapping; DISCONNECTED and the NO SIGNAL line sit top centre and fit their font size into the space above the zone; the glitch bands keep to either side of it. The flash, the barrel and the crack are never covered.

The pistol only ever points at the lens, there is no blood, and the owner is called only "Vassell Enha" or "the owner". His photo is used as given: lighting only hides or reveals the face and nothing is retouched or generated.

How it is built: one `requestAnimationFrame` loop with a delta clock drives every layer, the camera, the HUD, the one-shot sounds and the cue track, and every frame is a pure function of that clock, so a seek (refresh, new tab) renders the exact state. The plates are laid out as 3:2 sheets with "cover" geometry, in three parallax groups (far wall, mid with the sandwich and the owner, near pipes) on one slow eased dolly (two overlapping eases, so it never stops) with handheld drift made of three sines per axis at frequencies that never line up, four to six frames of micro-shake on the heavy steps, and a quantized depth-of-field blur. Every move is built from three curves, `outCubic`, `inOut` (in-out cubic) and a small `outBack`, plus a damped spring for the recoil; the smooth step is used only for light and opacity. The owner is drawn on a canvas and moved by one gait. The owner is a walk atlas, `walk-atlas.webp` (30 frames in a 6 by 5 grid of 432 by 743 cells, about 1 MB, built by `scripts/build_honeypot_walk.py` from the sharp `character-fullbody.webp` cutout with a small rig: each leg is its own polygon with its own half cycle offset, the cape lags and ripples at the hem, and the body bobs, sways and rolls, so both legs really move, the loop is exact and nothing is resampled or blurred) with `walk-atlas.json` for the cell geometry. The walk is driven by the planted foot: `walk-atlas.json` also lists where each boot touches down in every frame (`feet`), and for every point of his path the page solves which frame keeps the planted boot on the same spot of the floor while he moves on and grows toward the lens (he also grows about that boot, not about the middle of the sprite), and the other boot takes over when the first has rolled through its stance. In the QA check the planted boot stays within about 3 px of the floor between screenshots 100 ms apart. He is lit only from behind: while he stands in the doorway and walks he is drawn from `walk-atlas-dark.webp` (the same 30 frames as a black silhouette, about 430 KB, built by the same script: body and face crushed to near black, a thin red rim on his outline, two small dim red points for eyes, no glasses or face to read), and the lit atlas fades in over it only in the last 600 ms before the reveal. The steps are short and heavy, about 1.1 s each: three steps, 1.5 s of total stillness, two more (the music drops out 400 ms before the last one, which lands with a heavy thud), and then at 16.95 s the light dies for 120 ms with a crackle of its ballast and he is a step closer when it comes back, with a sting (not with reduced motion). Every heel strike shakes the camera 1.5 to 2.5 px and lifts the NOISE meter, the cage bulb dips dark on every second step, the cloak overshoots a little at each stop (`gait.over`), and the vignette tightens and the grain rises as he comes closer. The shadow and the wet reflection are redrawn from the frame on screen, and his height never goes over about 62 percent of the screen height. The door and the dust are drawn at 15 frames per second (10 with `is-lite` or reduced motion, and no dust there) and redrawn only when their frame changes; the walk is drawn on every display frame (at most 30 a second on a weak device), frame i crossfaded into frame i + 1 by the fraction of the cycle, so the gait has no visible steps between poses; the camera, parallax, fog and fades stay CSS transform and opacity. Every plate URL carries a build version (`ART_V` in `resources/js/honeypot.js`, bump it whenever an image in `public/img/honeypot/` is rebuilt), because the server caches images for 30 days but not JSON, and a cached old atlas with a new `walk-atlas.json` would draw pieces of the neighbouring frames; if the cells still do not tile the picture exactly, the grid is taken from the picture itself. The atlases are decoded once with `createImageBitmap`, there is one canvas for the figure and one for the door, and nothing is drawn while the tab is hidden. The door is the same idea: 18 frames in `door-atlas.webp` (a leaf warped from the closed plate and its back face, a red gap slit and a floor shadow in every frame) over `room-open-nodoor.webp`, with the closed plate cut open over the leaf; the leaf angle follows the timeline, so a seek at 8.4 s shows the half open door. The egg sandwich on the left shelf follows the room layer, crossfades to its lit version as the door opens, catches one slow glint once the door is fully open and plays a crunch when it is clicked or tapped. If the atlas fails to load, or `prefers-reduced-motion` is on, the standing cutout `character-fullbody.webp` is used as before, drawn as 16 horizontal strips (9 in lighter mode, 8 if the phone starts to drop frames), and the door is a 400 ms fade with no shake. Both are moved by one gait: a stride is a run of steps, each step is one phase from 0 to 1 between two heel strikes, and that phase drives the vertical bob (two peaks per two steps), a shoulder roll of 1.2 degrees about the hips, a weight shift of 6 px and a small scale rise at each heel strike, all scaled by his speed; in the fallback the strips follow his weight shift 120 to 180 ms late, the hem the latest; his floor shadow is a skewed, stretched, blurred copy of the silhouette and the wet reflection a flipped, faded copy, driven by the same position value as the body. Plates load in order of need with `img.decode()`; the black boot shows immediately, and the visual clock waits for the plates the next moment needs, then catches up slightly faster than real time (a resume only loads what the current moment needs). The aim plate is shifted sideways so his face sits on the centre of the screen (the walk also ends in the middle of the frame), and is composed for the screen: a portrait phone shows it natively, a landscape screen shows about 70 percent of its height at under 1x scale with the dark red sides extended by a mask, and the upscale is capped at 1.5x. Typography is Crimson Pro for the text box, Space Mono for its name plate and the HUD, Cinzel for DISCONNECTED and IBM Plex Mono for the Kewer terminal, loaded on this page only and checked with `FontFace` status before the text is read, with a fallback stack of Baloo 2 and system fonts. The pistol in the aim plate is baked into the photo, so `scripts/build_honeypot_aim.py` traces its outline, fills the hole from the mirrored face and a folded chest, blended in with a Poisson clone that takes every colour from the border of the hole (so the lit left cheek stays lit and the wall beside the jaw stays red; copying the unlit right cheek as it was left a dark patch on the cheek) to make `aim-clean.webp`, and cuts the pistol and hand out as `aim-gun.webp`; the pistol then rises as a separate layer and the whole plate takes over 150 ms after it settles, which is the same picture. Sound is one-shot effects with real silence in between, no loop and no drone, scheduled on the audio clock from the master timeline (a reload at second N resumes without replaying old sounds). Every voice has at least two layers and runs through its own gain (plus or minus 1.5 dB), random pitch (plus or minus 4 percent), a low-pass that closes with distance, a stereo pan (the footsteps follow him from left to right) and a 15 to 35 percent send to a procedurally generated cold-room reverb (1.8 s of decaying noise, 2.8 s for the shot), then one master gain and a compressor (threshold -18 dB, ratio 4:1, attack 5 ms, release 180 ms). The gunshot bypasses the duck, the glass follows it by 60 ms, and the power-off is a falling whine and a small pop. Real recordings are optional: put any of `door-creak`, `footstep-wet`, `drip`, `heavy-thud`, `cape-rustle`, `fluorescent-buzz`, `gunshot`, `glass-crack`, `zap`, `crt-off` or `stinger` (mp3, ogg, wav or m4a) in `public/audio/honeypot/`; the server lists the files that exist, the browser loads them with `fetch` and `decodeAudioData`, and a missing or broken file keeps the synthesized layers. Seven are bundled (`door-creak`, `footstep-wet` from a single step of a stairs recording, `drip`, `glass-crack`, `gunshot`, `zap` from a TV static clip and `crt-off` from a no-signal tone, each trimmed, mono and peak normalized, about 150 KB together); `heavy-thud`, `cape-rustle`, `fluorescent-buzz` and `stinger` stay synthesized. A recording has one loudness, so the footstep, stinger and thud intensity becomes its gain. The Suno cue `public/audio/honeypot-cue.mp3` (29.8 s) is fetched and decoded once and played once through the same master bus (compressor and a small reverb send) from an `AudioBufferSourceNode`, so it is sample accurate with the timeline and a reload at second N starts it at the matching second of the file. The file is placed, not stretched: its loudest bar (second 25.0) sits on the start of the face reveal (22.4 s), so it starts 2.6 s into the file and a `stop()` scheduled on the audio clock cuts it hard at the shot (26.6 s). Its gain is silent until the door opens, swells in as he appears, is strongest on the approach, climbs to its climax from the reveal at 0.55 before the bus, ducks only 4 dB under dialogue and effects, has one 300 ms gap right before the shot and nothing after it; if the decode fails, a plain `Audio` element plays the same file with the same envelope. Sound starts on load where the browser allows it. Where it does not, a dark CCTV card ("SINYAL TERTAHAN / KETUK UNTUK MELANJUTKAN") appears over the feed and any tap or key starts the sound and removes it; the timeline never waits for it and the card says nothing about leaving. There is no mute control.

Accessibility and safety: nothing flashes faster than three times a second and every flicker in the cold room is dark on dark; the door light and the face key light are gradual ramps. The muzzle flash is the only intentionally bright moment: it happens once, stays local to the face and the haze, and decays in 2 to 3 frames. With `prefers-reduced-motion` the trap, the shot, the text and the cut to Kewer stay, but the walk becomes a fade-in and the camera drift, shake, recoil, the pistol rise, the rack focus, tears and flicker are dropped, the flash becomes a soft 200 ms glow and the fades are slow. A lighter mode (4 cores or fewer, or under 640 px wide) uses fewer strips, no focus blur and fewer particles, and a phone that averages below about 42 fps for a few seconds is switched to it on the fly, along with a plain blend for the cracked lens.

Phase B is the Kewer scene: the video full screen with sound locked on (no controls, and a mute or volume change is undone), glitch layers, scanlines, grain, floating terminal windows in the same dark look as the windows over the sign-in lockdown video (a grey bar with three round lights and a centred title, pink `$` on commands, red refusals, a blinking pink cursor), stamped taunts, and a counter that shows only the seconds left. In both phases there is no way out offered and no "Leave site?" dialog (no `beforeunload` handler exists anywhere): the page asks for fullscreen on every press and claims Esc with the keyboard lock where supported, right click and every key are refused, the history is padded so Back stays on the trap, and each escape attempt answers with a small pop-up. There is no blue screen on this trap: spamming Back, F5 or any other way out only brings more pop-ups (the blue screen belongs to the sign-in pages' Kewer pause). Limits: Firefox and Safari have no Esc keyboard lock (Esc leaves fullscreen there and the next press puts it back), no browser lets a website stop closing the tab, Back, the address bar, Ctrl+W or Alt+F4; the server hold is what makes leaving pointless, because every address of the shop leads back to the trap until the 60 seconds end. The pose of the owner in the doorway is a cutout, so on a very large screen it can look soft; grain hides most of it. The older `public/img/honeypot/vassell-enha.webp` is no longer used by the page.

**Security records.** Every lockdown trigger is saved to the `security_events` table with the IP address, the browser, operating system and kind of device read from the User-Agent (`app/Support/UserAgent.php`, which also names attack tools such as sqlmap, curl or python-requests), an approximate country, city and network provider for the address (`app/Support/GeoIp.php`, using ip-api.com, cached for a day per address), the path and the username that was typed. A flood from one address within a minute stays one row with a hit counter. The superadmin sees them under **Security** in the sidebar (`/staff/security`), with weekly totals, the top country and a filter by reason; no staff role can open it. The locked screen shows the caller the same trace in its log lines and toast. Location is city level at best and names the VPN, proxy or Tor exit when one is used; precise GPS location is not collected, because a browser only gives it with the visitor's explicit permission. The records exist to protect the site and, if needed, to back a report to the police cyber unit or BSSN, who can ask the network provider who held an address at a given time. They are deleted after `SECURITY_EVENT_DAYS` days (default 90) and the Privacy page says so. `GEOIP_ENABLED=false` turns the place lookup off, and private or local addresses are never looked up. The page has two tabs. **Lockdowns** is that list, filtered by reason; the honeypot reason is labelled "Orang Bego yang Kejebak" there. **Sign-ins** lists every successful sign-in to `/staff` and `/superadmin` (table `sign_ins`, written in `app/Http/Controllers/Staff/AuthController.php`): the account, its role, the address, an approximate place (looked up after the response has gone out, so signing in is never slowed down), browser, system and device, with a filter by role and the count for the last seven days on the tab. A wrong password is never written there, and sign-ins are kept as long as the security events. Security and Website are for the superadmin only; every staff role gets a 403 on both.

**Blocking an address.** The superadmin can shut any address out of the whole site from the **Security** page: the Block button on a row (or the form at the top, which takes any address and an optional note) adds it to the `ip_blocks` table, and from then on every page answers that address with a dark 403 page ("YOU ARE NOT WELCOME HERE.") until it is unblocked there. The page counts how many times a blocked address was turned away and when it last tried. The delete button on a row removes every lockdown record for that address from the list; a block on it stays until lifted. The check runs on every request through `app/Http/Middleware/BlockBannedAddresses.php` against a cached list, so it costs one cache read, and the health check at `/up` is never blocked. You cannot block the address you are using, and if you ever lock yourself out anyway, `php artisan security:unblock <ip>` (for example from the Railway shell) lifts it.

**Keeping dependencies current.** Dependabot (`.github/dependabot.yml`) opens a grouped pull request every week for Composer and npm packages and every month for GitHub Actions, and the `audit` job in CI runs `composer audit` and `npm audit` so a package with a published security advisory turns the build red. Outdated software is how most sites get breached, so merge those pull requests once the tests pass.

**Staff security habits.** Use your own account and never share it, keep the password unique to Brread!, sign out on any shared or public device (turn off "Keep me signed in" there), and tell the admin right away if a password was seen by someone else so it can be rotated through `ADMIN_PASSWORD` or the matching `STAFF*_PASSWORD` variable.

**Speed on a remote database.** Every page makes about 5 to 13 queries, plus session reads and writes, and each request opens its own database connection. When the app and the database sit in different regions, that adds up to seconds. Keep both in the same region (Vercel pinned to Singapore with `"regions": ["sin1"]` in `vercel.json`, next to a Supabase project in Singapore; without it Vercel Hobby runs functions in the US and every page takes many seconds). Setting `DB_PERSISTENT=true` reuses the Postgres connection between requests, and `SESSION_DRIVER=file` / `CACHE_STORE=file` keep session and cache reads off the database (sessions then end on every redeploy).

**Writable storage after start.** The container entrypoint runs `migrate` and `db:seed` as root, and the seeders write cache entries. A root-owned `storage/framework/cache/data` used to stop the php-fpm workers (`www-data`) from writing any new cache entry, so with `CACHE_STORE=file` every route that writes the cache answered 500: the captcha image and the sign-in forms (rate limits), the `/admin` honeypot, the lockdown and the order and review forms. `docker-entrypoint.sh` now hands `storage`, `bootstrap/cache` and `database` back to `www-data` right before nginx and php-fpm start.

**Hardening in place.** Every response carries `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS over HTTPS and a Content-Security-Policy (`app/Http/Middleware/SecurityHeaders.php`) that allows framing only Google Maps (for the contact page map) and nothing else. Sign-in is rate limited, order input is validated on the server and prices are always recalculated there, and all user text is escaped on output. On Supabase, a migration turns row level security on for every table so the public API key cannot read the database; the app itself connects as the owner and is unaffected. Sign-in is throttled per account+address (10 a minute), per address (30 a minute), and per account alone regardless of address (20 every 10 minutes), so spreading login attempts across many IPs does not avoid the limit. The `X-Powered-By` header is stripped, and an order review can be written once and not replaced. A black-box pentest (November 2026: exposed files, headers, CORS, login abuse including a distributed/multi-IP brute-force check, SQL injection, XSS, CSRF, role access, price tampering, malformed order payloads, review abuse) is covered by `tests/Feature/PentestRegressionTest.php`, plus a live test against the deployed site that confirmed no SQL injection or auth bypass.

**Container hardening.** The production image (`Dockerfile`) runs nginx + php-fpm under supervisor instead of `php artisan serve`, which is Laravel's own development server and not meant to take production traffic. Every HTTP request is handled by an nginx and php-fpm worker running as the unprivileged `www-data` user (set by `chown` in the Dockerfile and php-fpm's own pool default), while the master processes still start as root only to bind the port and supervise their workers, so a bug in request handling never runs with root privileges. The Postgres connection also now defaults to `DB_SSLMODE=require` (`config/database.php`) instead of `prefer`, which would otherwise silently fall back to an unencrypted connection to Supabase if the TLS handshake had any trouble.

### What each role can open

| | <img src="./docs/readme/icon-mrp.svg" width="16" height="16" align="absmiddle" alt="" />&nbsp; MRP | <img src="./docs/readme/icon-hr.svg" width="16" height="16" align="absmiddle" alt="" />&nbsp; HR | <img src="./docs/readme/icon-accounting.svg" width="16" height="16" align="absmiddle" alt="" />&nbsp; Accounting | <img src="./docs/readme/icon-sales.svg" width="16" height="16" align="absmiddle" alt="" />&nbsp; Sales | <img src="./docs/readme/icon-menu.svg" width="16" height="16" align="absmiddle" alt="" />&nbsp; Menu |
|---|:---:|:---:|:---:|:---:|:---:|
| <img src="./docs/readme/icon-access.svg" width="16" height="16" align="absmiddle" alt="" />&nbsp; **Admin** | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> |
| **MRP staff** | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> | | | |  |
| **HR staff** | | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> | | |  |
| **Accounting staff** | | | <img src="./docs/readme/icon-check.svg" width="18" height="18" alt="Yes" /> | |  |

The sidebar lists only the modules your role can open, and the URL of any other module returns a 403.

### Batch save and the keyboard

MRP, HR and Menu are edited like a spreadsheet. Change as many rows as you like, then save them in one go.

- **Dirty rows.** A changed row gets a tinted background and a dot, and each changed field shows what it was before ("was: 8,000"). Nothing is sent until you save.
- **Save all.** The bar pinned to the bottom of the page counts the changed rows. **Save all changes** (or **Ctrl+S**) sends only those rows. **Discard all** puts everything back, and **Revert** on a row puts back just that row. **Esc** inside a field puts that field back.
- **All or nothing.** The server saves every changed row in one database transaction. If one row is wrong, nothing is saved: the page scrolls to the first problem and shows the message under that field, and every other edit stays on screen so you can fix it and save again.
- **Someone else edited it first.** Each row carries a short version token. If the row changed in the meantime (another tab, another person, a new order), that row is rejected with "Changed by someone else" and the page offers to reload. You never overwrite newer data by accident.
- **Leaving with unsaved changes.** Clicking a link or the browser's back button opens a dialog with **Save all and leave**, **Discard and leave** and **Stay here**. Closing the tab shows the browser's own warning. This only applies on staff pages.
- **Endpoints.** `POST /staff/mrp/bulk`, `/staff/menu/bulk` and `/staff/hr/bulk` (routes `staff.mrp.bulk`, `staff.menu.bulk`, `staff.hr.bulk`), each behind the same role middleware as its page and limited to 30 requests a minute. They reply with the new version of every saved row, so the page can carry on without a reload. The old single-row endpoints still work.
- **MRP** keeps one stock movement per changed row, so the history stays exact. A row counts as changed when you fill in its quantity. The note at the top applies to every row, and a note typed on a row replaces it for that row.

**Arrow keys.** On the table pages the arrow keys move between cells: Up and Down stay in the same column (also across the Bread, Ice cream and Topping lists), Left and Right go to the next cell (inside a text field only once the caret is at its edge), **Enter** moves down and **Shift+Enter** up, **Home** and **End** jump to the first and last cell of the row, **Page Up** and **Page Down** move ten rows, **Ctrl+Home** and **Ctrl+End** go to the first and last cell. On a number field, **Shift+Up** and **Shift+Down** change the value. **Tab** and **Shift+Tab** keep working as usual, so the keyboard never gets stuck. The Orders list works the same way row by row (Enter opens the tracking page), and so does the sidebar menu. A short tip about the keys shows once per session and can be dismissed.

### Modules

<details>
<summary><b>MRP</b>: ingredient stock at <code>/staff/mrp</code></summary>

<br />

- The dashboard shows each ingredient's stock level, category, reorder point and status.
- A low-stock alert appears when an ingredient reaches its minimum.
- To restock or correct a count, fill in the quantity (with the stock in or out direction) on each ingredient you changed, add a note, and press **Save all changes**. All rows are saved together. If you enter a restock cost, it is booked as an expense in Accounting.
- The full history of stock movements is at `/staff/mrp/movements`.
- Customer orders deduct stock automatically at checkout, so you never subtract those by hand.

</details>

<details>
<summary><b>HR</b>: employees and duty rotation at <code>/staff/hr</code></summary>

<br />

- Add employees, then edit the name, position, phone, duty order and active status right in the table and press **Save all changes** (see Batch save above).
- The duty rotation puts 3 active employees on shift for 3 days at a time. It follows the rotation order, so deactivating or reordering someone changes the schedule right away.

</details>

<details>
<summary><b>Accounting</b>: cash flow at <code>/staff/accounting</code></summary>

<br />

- Customer orders appear as money in, and the expenses you log appear as money out.
- To log an expense, pick a category: Ingredients, Utilities, Salaries, Equipment, Rent or Other. You can delete an expense you entered by mistake.
- Choose a date range to see the opening balance, income, expenses, closing balance and expenses by category.
- Export the report and ledger to an `.xlsx` file.

</details>

<details>
<summary><b>Sales</b>: what sells at <code>/staff/sales</code> (admin only)</summary>

<br />

- Best-selling combinations of flavor, bread and topping.
- Rankings for flavors, breads and toppings, including the ones that haven't sold yet.
- Sandwiches sold and revenue per day, week or month, compared with the previous period.
- The busiest days and hours.

</details>

<details>
<summary><b>Reviews</b>: every customer review with filters and search at <code>/staff/reviews</code> (admin only)</summary>

A sidebar module for the superadmin (`User::MODULE_REVIEWS`, `ReviewController`). The top shows the total, the average, the reviews of the last 24 hours, how many have a photo and how many are hidden. A dropdown filters (all, shown on the site, hidden, with a photo, words only, one or two stars) and the search box looks through the name, the order number and the words; 12 reviews a page. Each card shows the photo, stars, the full name, the words and when it came in, with three actions: **Sembunyikan / Tampilkan** keeps a review off the public pages (Home, About and `/reviews`) without deleting anything, **Turunkan foto** deletes only the picture, and **Hapus** removes the stars, the words and the photo for good (the order stays, and the customer could review again). Hide and take down reuse the Website routes, so the older review cards in Website keep working.

**Adding a review and framing photos.** The Tambah ulasan form at the top lists finished (and ready) orders that have no review yet; the admin picks one, the stars, the words and an optional photo (the browser shrinks it to 1600 px first, like the customer form), and it is saved as a normal review. Each card has **Edit ulasan** (fix a typo in the words or change the stars; the words can never be left empty) and **Edit foto** (or Tambah foto when there is none): swap the picture and set how it sits in the frame, with the card's own frame changing live. **Otomatis** fills the frame when the photo is close to the frame's 4:5 shape and otherwise shows it whole; **Penuhi frame** always fills it; **Foto utuh** always shows the whole picture. Zoom (100 to 300 percent) and two position sliders pick what the frame centres on when it has to crop. The settings live on `review_photos` (`fit`, `zoom`, `focus_x`, `focus_y`, migration `2026_11_26_210000`) and apply on Home and `/reviews` through the `.review-frame` CSS (`ReviewPhoto::frameStyle()` hands over the variables). The empty space beside or above a photo that is shown whole is filled with a pink Brread! sprinkle pattern, so a portrait or wide photo still looks like part of the site. The photo frames on Home and `/reviews` are now 4:5, taller than before, so portrait photos are no longer cropped to a thin strip.

**New navbar logo.** The redesigned Brread! logo (transparent, trimmed to its outline) now sits in the public header (`resources/views/partials/navbar.blade.php`). It is served as `public/img/brand/brread-logo.webp` (about 40 KB) with a small palette PNG fallback (`brread-logo.png`, about 26 KB), both 600 px wide so they stay sharp on a 3x phone screen, in a `<picture>` with width and height attributes so the bar never shifts while it loads, and the WebP is preloaded in the layout head. It keeps its own shape (`object-fit: contain`, automatic width, no box, border, badge or shadow) and is 56 px tall on desktop (about 99 px wide), 52 px on tablet and 48 px on phones, which leaves about 12 px of strawberry above and below it in the 80 px bar, so it sits level with the links, Cart and music button instead of crowding the top edge (74 px looked too big). The suggested 155 to 180 px width would be 88 to 102 px tall, taller than the bar, so the size follows the bar instead. The hover is a small lift (1 px, 3 percent), with no rotation. The logo still links Home, and the cart, music and menu buttons, the links and the melting drip are untouched. The staff panel, the intro, the receipts and the sign-in page still use `public/logo.png`.

**Pinning reviews and the Home loop.** In Reviews, every visible review has **Pin ke atas** (and **Lepas pin**): up to three reviews can be pinned at once (`ReviewFeed::PIN_MAX`, column `orders.review_pinned_at`, migration `2026_11_27_200000_add_review_pinned_at_to_orders`). On Home, the three polaroids in "Made by our customers" are the pinned reviews first, in the order they were pinned (a pinned review with words only gets the sprinkle frame with a big quote mark instead of a photo), and the newest photo reviews fill whatever spots are left; the empty dashed frames only appear when there is still room after that. A hidden review cannot be pinned, and hiding or deleting a pinned review lets go of its pin. Under the polaroids a text-only loop, "what everyone is saying", runs every visible review that has words (pinned first, then newest, up to 60, photos left out) from right to left and starts over by itself; it pauses on hover or focus, and with reduced motion on it becomes a row that scrolls sideways. **View all reviews** opens `/reviews`, which lists the 30 newest photo reviews (pinned first) and then up to 200 words-only reviews. Covered by `ReviewManagementTest`.

**Icons survive Chrome's page translation.** A phone with Chrome set to translate pages into Indonesian also translated the icon names ("shopping_bag" became "TAS_BELANJA"), and the icon font then drew the raw words over the builder and the cart. `resources/js/no-translate-icons.js` marks every `.material-symbols-outlined` span `translate="no"` when the page loads and again for icons Alpine adds later (a MutationObserver), so only the real words are translated and the icons stay icons.

**More than one photo per review.** A customer can attach up to four photos (`ReviewPhoto::MAX_PER_REVIEW`) to one review: the status page picker takes several files at once, shows each as a small polaroid with its own remove button and an "add more" tile, and the browser shrinks every one to 1600 px before sending (`photos[]`; the old single `photo` field still works). Photos still need a review text of at least 10 characters. The server refuses a fifth photo and keeps the review untouched. Migration `2026_11_26_220000_allow_many_photos_per_review` drops the unique index on `review_photos.order_id` (a plain index replaces it); run `php artisan migrate`. `Order::reviewPhoto()` stays as the first (cover) photo and `Order::reviewPhotos()` returns all of them. On Home and `/reviews` a review with several photos shows the first in the big frame plus a row of small thumbnails to flip between them (`resources/views/components/review-gallery.blade.php`); each photo keeps its own frame settings. In the Reviews module a card with several photos shows a thumbnail strip: click a thumbnail to edit that photo (replace the picture, fit, zoom, position, or Turunkan foto for that one only), or use **Foto lagi** to add another until the limit. Hapus on a review still removes all its photos. Covered by `ReviewPhotoTest` and `ReviewManagementTest`.

</details>

<details>
<summary><b>Website</b>: orders switch, contact person, address, hours, promises and customer reviews at <code>/staff/site</code> (admin only)</summary>

<br />

- **Taking orders**: one switch pauses checkout (sold out, a holiday, a broken freezer). The builder still works, the cart shows the message you write in a yellow note with checkout off, and `POST /api/orders` answers 503 with the same message.
- **Where the counter is**: the short name, the full address (one line per row) and what Google Maps searches for. Contact (text, copy button, map and its links), About, the footer and the receipt all read it.
- **Opening hours**: open and close times (close must be after open), used by the OPEN/CLOSED sign, the week strip, About and the footer. A switch closes the counter for now (a holiday) with the note the sign shows.
- **Delivery promises and promo**: the delivery minutes and how long the box keeps it frozen (Home, About and Contact promise them), and the promo line after "Tag @handle" on Home.
- **Contact person**: the contact name (optional), the phone number to call, a WhatsApp number (optional) and the Instagram handle. The Contact page, its call and chat buttons, Home and the printed receipt read them at once (`app/Support/ContactInfo.php`; it and `app/Support/ShopSettings.php` keep everything in the `site_settings` table, cached). Until something is saved the launch values are used. **HR switches the chat buttons.** Each WhatsApp admin is matched by name (case and any note in brackets ignored, so "Atmint Gatot (Aura++)" is the HR employee "Atmint Gatot") to an employee in HR. Switch that employee's Active toggle off and the admin's chat button leaves Contact and the cart at once; switch it on and it returns. An admin with no HR record is always shown. Migration `2026_11_27_080000_add_atmint_rusdi_and_gatot_to_employees` adds Atmint Rusdi and Atmint Gatot (Customer Service) next to Atmint Amba. The checkout button always names the admin it opens ("Confirm and chat Atmint Gatot"), even when only one admin is left; an entry saved without a name keeps the generic "Confirm and chat on WhatsApp". Orders that already name an admin keep that name in Orders and Sales. Note that active HR employees also join the shift rotation, so these rows count there too.
- **Customer reviews**: the 60 newest reviews with their photos. **Hide from site** keeps a review off Home and `/reviews` without deleting it (the rating stays in the reports and on the customer's own page), **Show on site** brings it back, and **Take photo down** deletes a photo for good while the words stay.

</details>

<details>
<summary><b>Menu &amp; Prices</b>: breads, flavors and toppings at <code>/staff/menu</code> (admin only)</summary>

<br />

- Three lists, one per kind: Bread, Ice cream and Topping. Each row shows its price, stock and whether it is on the menu.
- **Add Item** creates a bread, an ice cream flavor or a topping. A flavor also needs a color, which tints its layer in the Studio's 3D preview. You can enter a starting stock, which is booked as a restock in the movement history. Without stock the builder shows the new item as Sold Out until you restock it here or in MRP.
- Change names, prices, colors and the on-menu switch straight in the rows, then press **Save all changes**. The message tells you how many items changed. Orders already placed keep the price they were sold at, so the books and the sales report never shift.
- The kind cannot change, and a name can only be used once per kind. A clash is reported under the field, also when two rows in the same save would end up with the same name.
- Switching an item off takes it off the menu and out of the builder without losing anything, and switching it on brings it back.
- **Delete** only appears for an item nobody has ever ordered. Anything that appears in an order can only be hidden, so sales history stays whole.
- New items show a generic bread or ice cream photo in the storefront. The signature creations and the toppings' pictures in the 3D preview are built from the original ingredient names, so hiding or renaming one of those makes the signature that uses it unavailable.
- The deploy seeder no longer overwrites this data. It only inserts the original seven ingredients when they are missing, so prices, names, hidden items and new items you set here survive every deploy.

</details>

<img src="./docs/readme/banner-06.svg" width="100%" alt="Section 6: The Tech Stack" />

## Tech stack

<b>Backend</b><br />
<img src="./docs/readme/chip-laravel-13.svg" height="32" alt="Laravel 13" /> <img src="./docs/readme/chip-php-83.svg" height="32" alt="PHP 8.3" /> <img src="./docs/readme/chip-sanctum.svg" height="32" alt="Laravel Sanctum" /> <img src="./docs/readme/chip-phpspreadsheet.svg" height="32" alt="PhpSpreadsheet" />

<b>Frontend</b><br />
<img src="./docs/readme/chip-blade.svg" height="32" alt="Blade" /> <img src="./docs/readme/chip-tailwind-css-4.svg" height="32" alt="Tailwind CSS 4" /> <img src="./docs/readme/chip-alpinejs.svg" height="32" alt="Alpine.js" /> <img src="./docs/readme/chip-axios.svg" height="32" alt="Axios" /> <img src="./docs/readme/chip-vite.svg" height="32" alt="Vite" />

The 3D sandwich runs on <b>three.js</b>, loaded as its own chunk only where it is shown: the home hero (three ready-made combos to flip through) and the Studio on `/builder`. Browsers without WebGL, or with data saver on, fall back to a photo. Any element with a `data-tip` attribute gets a tooltip on hover and keyboard focus (`initTooltips()` in `resources/js/app.js`). The storefront's handmade layer is plain CSS and SVG in `resources/css/app.css`: a drifting sprinkle wallpaper (`.doodle`), melting section edges (`partials/drip.blade.php`), taped polaroids for customer photos, and a two-second entry intro that plays once per browser session and is skipped under `prefers-reduced-motion`. Clicking the logo or the Home link in the navbar (desktop and mobile menu) from another page plays a short, about one second version of the same intro before Home: `app.js` stores a timestamp flag (`brreadHomeNav`, only for plain left clicks, never when already on Home) and the inline script in `layouts/app.blade.php` reads it before first paint and adds `html.quick-intro`, which shortens the timings of the same keyframes (`html.quick-intro #brread-intro` rules in `app.css`). It never plays together with the full intro, it is skipped under reduced motion, it is CSS driven (hidden by CSS at 1.0s, node removed by `app.js`, hard cap 1.6s), and the `pageshow` handler clears it when a page comes back from the back/forward cache. The About page (`/about`) is a long scroll story: <b>Lenis</b> smooths the scrolling and `resources/js/about.js` drives the pinned chapters, the sideways strip and the 3D sandwich from scroll position; it loads only on that page and the page stays readable without it. The scrollbar is custom (`initScoopbar()` in `resources/js/app.js`): a small ice cream sandwich that rides the right edge and leaves a melted trail. With a mouse it is always there and the whole rail drags; on touch screens a smaller one appears while the page moves, can be dragged by the sandwich, and fades out when scrolling stops. On phones the drips render at two-thirds size and their droplets are clipped to the viewport, so nothing widens the page. Ingredient cut-outs for the Menu and About pages live in `public/img/cutout/`.

<b>Data</b><br />
<img src="./docs/readme/chip-sqlite.svg" height="32" alt="SQLite" /> <img src="./docs/readme/chip-database-sessions.svg" height="32" alt="Database sessions" /> <img src="./docs/readme/chip-database-queue.svg" height="32" alt="Database queue" />

<b>Quality</b><br />
<img src="./docs/readme/chip-phpunit.svg" height="32" alt="PHPUnit" /> <img src="./docs/readme/chip-laravel-pint.svg" height="32" alt="Laravel Pint" />

<b>Deploy</b><br />
<img src="./docs/readme/chip-docker.svg" height="32" alt="Docker" />

The Dockerfile builds the assets, migrates, seeds and serves the app.

<img src="./docs/readme/banner-07.svg" width="100%" alt="Section 7: Run It Locally" />

## Run it locally

You need PHP 8.3 with the `sqlite`, `zip` and `gd` extensions, Composer 2 and Node.js 22.

<div align="center">
<img src="./docs/readme/terminal.svg" width="100%" alt="A terminal typing the setup commands, ending with the server running on http://127.0.0.1:8000" />
</div>

The same commands, ready to copy:

```bash
git clone https://github.com/vassellenha/KWU-BRREAD.git
cd KWU-BRREAD

composer install
npm install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed
npm run build

php artisan serve
```

| | |
|---|---|
| Storefront | http://127.0.0.1:8000 |
| Staff portal | http://127.0.0.1:8000/staff |
| Admin portal | http://127.0.0.1:8000/superadmin |

While you work on the frontend, run `npm run dev` in a second terminal instead of `npm run build`.

**Shortcuts.** On macOS, Linux or WSL, `make setup` runs the whole block above and `make` lists the rest (`make serve`, `make test`, `make fresh`, `make docker`). On Windows PowerShell, `powershell -ExecutionPolicy Bypass -File scripts\setup.ps1` does the same setup and stops with a clear message if PHP, Composer or Node is missing.

<img src="./docs/readme/banner-08.svg" width="100%" alt="Section 8: Run It In Docker" />

## Run it with Docker

```bash
docker build -t brread .
docker run -p 8080:8080 -e APP_KEY="base64:$(openssl rand -base64 32)" brread
```

Open http://localhost:8080. The container migrates and seeds the database every time it starts, and it listens on the port in the `PORT` variable (8080 by default). The data lives in a SQLite file inside the container, so it resets when you replace the container.

<img src="./docs/readme/banner-09.svg" width="100%" alt="Section 9: Test It" />

## Tests

```bash
php artisan test
```

GitHub Actions (`.github/workflows/ci.yml`) builds the assets and runs the suite on every push to `main` and on every pull request, and the badge at the top shows the result. The suite starts every test from a fresh database, so a data migration that adds rows to a table the seeders also fill (the two Atmint employees in `2026_11_27_080000_add_atmint_rusdi_and_gatot_to_employees.php`) only runs when that table already has rows, and the test that checks it is in `HrModuleTest`. A test that places an order through the API must use a real customer name (letters, spaces and `. ' -`, at least two characters), because checkout refuses anything else.

CI fails on any PHPUnit warning, not only on failed tests, so a data provider must pass exactly as many arguments as its test method accepts.

The feature tests cover both login portals, role access, ordering with stock deduction, the order tracking page with its print receipt and barcode, the MRP, HR, accounting, sales and menu modules, and the batch save endpoints (all or nothing, per-row errors, version conflicts, roles, throttling).

<img src="./docs/readme/banner-10.svg" width="100%" alt="Section 10: The Layout" />

## Project layout

```text
app/
  Http/Controllers/Api/      public API: components and orders
  Http/Controllers/Staff/    login and the MRP, HR, accounting, sales and menu modules (MRP, HR and Menu each have a bulk save action)
  Http/Requests/Staff/       form requests, including the three Bulk* requests that validate every changed row
  Models/                    Component, Order, OrderItem, StockMovement, Employee, Expense, User
  Services/                  CashflowExporter, SalesReport, ShiftScheduler
  Support/RowVersion.php     the per-row version token behind batch save conflict checks
  Support/HomeMenu.php       the menu as the public pages describe it: lists, counts, hero chips, combo cards
database/                    migrations and seeders
resources/views/             storefront pages, staff portal, shared partials
resources/js/studio3d.js     the Studio's 3D scene: slab models, toppings, lighting, orbit controls
resources/js/staff-batch.js  Alpine batchForm: dirty tracking, Save all, discard, guard dialog
resources/js/staff-grid.js   x-grid-nav: arrow-key navigation for tables, lists and menus
public/img/studio3d/         baked PBR textures (colour and normal maps) for breads, ice creams and the marshmallow skin
scripts/                     build_studio3d_textures.py re-bakes those textures from public/img/ingredients; build_studio3d_flavors.py bakes the drawn flavors (add a slug to bake only that one: python scripts/build_studio3d_flavors.py matcha); build_studio3d_toppings.py bakes the marshmallow textures and the flat art of the mini toppings; setup.ps1 is the Windows setup
Makefile                     shortcuts: make setup, serve, test, fresh, docker
.github/workflows/ci.yml     CI: asset build and the PHPUnit suite
routes/                      web.php and api.php
docs/                        staff guide
tests/                       feature and unit tests
```

<img src="./docs/readme/banner-11.svg" width="100%" alt="Section 11: The Maker" />

## Author

Built by [Vassell Enha Atthayya](https://github.com/vassellenha).

<div align="center">
<img src="./docs/readme/footer.svg" width="100%" alt="Built in Jakarta. Your Bread. Your Scoop. Your Happiness." />
</div>


**Pictures of the sandwich.** The stock photos of a single folded slice are gone. The sandwich pictures on About, Contact and the Home steps (`public/img/marketing/product-*.jpg`) are renders of the real product, two slices of bread with a flat slab of ice cream between them, made with the same 3D scene as the Studio. The ice cream step shows the actual slabs, and the delivery step shows the brown cardboard Brread! box with the logo on it. The three Home "How it works" pictures are the photo files `how-bread.jpg`, `how-icecream.jpg` and `how-toppings.jpg` (bread on a board, the five ice cream blocks, and bowls of marshmallows, gummy bears and sprinkles); they have their own names because the server caches images for 30 days, so a changed picture under an old name would not show up.

**About follows the signature combos.** The full-screen stacking cards on About are the signature combos the admin has switched on (Menu, Signature combos), one card each with its name, description and price, in the order set there; hidden combos and combos on Vanilla or Strawberry are left out. A card shows the photo uploaded for that combo and falls back to the built-in render of its flavor until one is uploaded, and the slab and topping pictures beside it follow the flavor and the first topping of the combo. The big picture beside the 3D sandwich uses the same uploads. The old photo wall is gone; the section after the cards keeps only the numbers. Replacing or removing a photo in the admin changes About at once. In the pinned "look inside" chapter the 3D sandwich now starts as chocolate and melts into matcha, a smooth crossfade tied to the scroll (a second skin fades in over the slab, `setFlavorMix` in `resources/js/studio3d.js`), while the slab is pulled apart, then gets its sprinkles (`sandwichStateAt` in `resources/js/about.js`). The "How one gets made" strip uses five pictures: `how-bread.jpg`, `how-icecream.jpg` and `how-toppings.jpg` (shared with the Home steps), `how-box.jpg` (the kraft box) and `how-combos.jpg` (five finished sandwiches).

**Orders list hides cancelled orders.** In the staff Orders page the "Semua Pesanan" tab no longer lists cancelled orders (and its search skips them); they sit only under the Cancelled tab.

**QRIS in the confirmation chat.** The green **Chat WA** button in Customer Orders now opens a message that, besides the order number and total, asks the customer to pay the exact total by scanning the shop's QRIS and to send the proof of payment in the same chat. The QRIS is the picture `public/img/qris.jpg`, sent as a link that WhatsApp shows as a preview (`wa.me` cannot attach a file), so it replaces the sandwich photo that used to be the preview. Replace that file to change the QRIS. Once the money is in, staff press **Sudah Dibayar** by hand and the customer's tracking page turns to paid (`Order::getWhatsappUrlAttribute`, covered in `StaffBatchSaveTest`).

**Four steps, ending at Siap Diambil.** The customer's tracking page and the staff Orders page share the same four steps: 1. Masuk, 2. Pembayaran berhasil, 3. Pesanan disiapkan, 4. Pesanan siap diambil. The old "Pesanan Diterima" button is gone, so the customer has nothing to press: the order stops at Siap Diambil. Staff move an order forward with **Sudah Dibayar**, then **Disiapkan** (status `processing`, `preparing_at`), then **Siap Diambil** (status `ready`, `ready_at`); each one only works in order and the tracking page updates with it. Confirm stays as the gate that turns on the public tracking link, but it is not shown as a step. A step that has not happened yet shows an hourglass and its own label, and only the step being waited on turns: "2. Menunggu pembayaran" until the payment is recorded, "3. Pesanan dalam antrean" until staff press Disiapkan, "4. Pesanan dikemas" until staff press Siap Diambil; each then flips to "Pembayaran berhasil", "Pesanan disiapkan" and "Pesanan siap diambil" with its own icon. The staff tabs are Semua Pesanan, Masuk (pending and confirmed, with the count badge), Pembayaran Berhasil, Disiapkan, Siap Diambil and Dibatalkan. A ready order can no longer be cancelled. The migration `add_preparing_and_ready_steps_to_orders` adds `preparing_at`, renames `received_at` to `ready_at`, turns old `completed` orders into `ready` and widens PostgreSQL's status check; run `php artisan migrate`. Covered by `tests/Feature/OrderStagesTest.php`.

**Pickup date.** Staff can set the day a customer collects an order, for example a market day. In the Orders page every order that is not cancelled has a date field and a **Tgl Ambil** button beside the other actions; saving an empty date takes the date off again. The date must be today or later and within a year (`OrderManagementController::setPickupDate`, route `staff.orders.pickup-date`, column `orders.pickup_on`). The customer's tracking page shows it as **Diambil pada** on the ticket and in the status note while the order is paid, being prepared or ready; saving it bumps `updated_at`, so an open tracking page notices the change on its next poll. A cancelled order hides it. The migration `add_pickup_on_to_orders_table` adds the column; run `php artisan migrate`. Covered by `tests/Feature/OrderPickupDateTest.php`.

**Filtering by pickup day and confirmation.** The Orders page has a filter bar under the status tabs with a **Tanggal ambil** dropdown: one entry per coming pickup day with its number of orders and sandwiches ("Rab, 3 Des · 6 pesanan · 8 sandwich", today marked), an entry for orders that have no day yet, and **Semua tanggal ambil**. Picking a day lists only the orders collected that day, and a line under the bar names who they are with the sandwiches each one holds; cancelled orders are left out of the counts. It combines with the status tabs and the search (`?pickup=2026-12-03`, or `?pickup=none`, in `OrderManagementController::index`, sandwiches counted by `Order::sandwichCount()`), and each row shows its pickup day under the status badge. Two tabs, **Belum Dikonfirmasi** (status pending) and **Sudah Dikonfirmasi** (confirmed, waiting for payment), replace the old **Masuk** tab, which held both (`?status=pending` still works). The status tabs stay on one row that scrolls sideways instead of wrapping, the active one carries `aria-current`, and the date field in the actions column is one joined pill (**Ambil**, the date, **Simpan**). Covered by `tests/Feature/OrderPickupFilterTest.php`.

**Atmint and sales per order.** Checkout records which atmint the customer chose to chat with (`orders.chat_admin`, only names on the WhatsApp list are kept), and `orders.sold_by` holds the sales or marketing person who brought the order in. The same filter bar has a **Chat via atmint** dropdown with order and sandwich counts per atmint (plus 'Belum tercatat'), next to the search box; both dropdowns apply the moment you pick, and **Reset** clears them. Each row has two dropdowns under the customer that save the moment they change, so there is no extra button: the atmint, and the sales or marketing person, picked from the active people in HR (plus the atmints) and refused if the name is not on that list. Sales gains two cards, orders by atmint and orders by sales/marketing. The migration credits every order placed on 26 Nov 2026 to Jordan, and a later one rewrites that name to the way HR spells it. A second migration fills the atmint for the customers the team already knew about and leaves everyone else as 'Belum tercatat'.

**More admins in checkout.** The WhatsApp field under Contact now takes up to five admins (it was three). The migration `add_atmint_chicarron_to_contact_whatsapp` appends **Atmint Chicarron: +62 896-0275-1180** to the list already stored in the site settings, skips a shop that has no admins saved yet, and does nothing when the number is already there.

**Checkout ends on WhatsApp.** After the customer presses Checkout, the "Is this correct?" card asks them to confirm name and number; its button now reads **Confirm and chat on WhatsApp**. The order is placed first (so it has its id), then the page opens the shop's WhatsApp with a ready message: name, phone number, order id and total, with a few emoji, opening with "Haloo <the picked admin's name>!" (`cartDrawer.buildWaUrl` in `resources/js/app.js`; the browser encodes the emoji itself, so they arrive intact). The "Order placed" card stays on screen with an **Open WhatsApp** link in case the redirect is blocked. The WhatsApp field under Contact in the superadmin panel takes one to five admins separated by commas, written `Atmint Amba: 0821 3601 9367, Atmint Sandi: 0811 6362 805` (the name is optional; `PhoneNumberList` rule, `ContactInfo::get()['whatsapp_links']`, handed to the cart as `data-wa-admins`). Each admin can carry a message style in brackets after the number, `(ceria)` for a playful text with text emoticons like `^_^` and `<3` (real emoji arrive as broken symbols in some WhatsApp apps) ("Haloo Atmint Amba!", the default) `(kuno)` for a joke in old-fashioned English ("Hail, noble Atmint Chicarron! Thus do I write unto thee"), or `(formal)` for a corporate one ("Halo, Atmint Sandi.", "Dengan hormat" and a sign-off with the customer's name); the greeting uses the name written in the panel. With several admins the "Is this correct?" card has one button per admin and the customer picks who to chat with; the public Contact page lists all of them. While the field is empty there is no redirect and the card says the shop will message the customer. Payment (QRIS or any other method) is then arranged by hand in that chat, and the staff **Chat WA** button still sends the confirmation with the QRIS link. Both message styles now list every creation in the order (quantity, **Roti**, **Es krim**, **Topping**, or "tanpa topping"), copied from the cart before it is cleared, so the admin can prepare it without asking. In staff Customer Orders the **Rincian Item** cell shows the toppings too and has a **Lihat detail** button that expands each creation into bread, ice cream flavor and toppings (the row's Enter key still opens the tracking page; the button is its own control). Covered by `tests/Feature/CheckoutWhatsappTest.php`.

**Pay at pickup.** The "Is this correct?" card has a second button, **Pay at pickup**, for customers who would rather pay at the counter than chat. It places the order with `pay_on_pickup` set (new column, migration `add_pay_on_pickup_to_orders_table`; run `php artisan migrate` on Railway), skips WhatsApp, and sends the customer straight to their tracking page: the API gives such an order its `confirmation_token` at creation and returns `status_url`, and `cartDrawer.checkout(admin, payOnPickup)` redirects there after a short pause (the "Order placed" card keeps a **Track my order** link in case the redirect is blocked). Staff **Confirm** keeps the link the customer already has instead of making a new one, so it never breaks. The tracking page says to pay at the counter, and the staff Orders list shows a **Bayar di tempat** badge on those rows. Covered by `tests/Feature/PayOnPickupTest.php`.

**Delete an order (admin only).** Customer Orders has a red **Hapus** button on every row, shown and allowed for the admin (superadmin) role only (`DELETE /staff/orders/{order}`, `OrderManagementController::destroy`). It is for dummy and test orders that should not sit in the sales charts and the accounting ledger: after a confirm dialog the order, its items and its review photo are removed for good. Stock the order still holds is returned first with an adjustment in the stock history (a cancelled order already gave it back, so nothing is returned twice). Other staff roles get a 403 and never see the button. Covered by `tests/Feature/OrderDeleteTest.php`.

**Paid status and the tracking stamps.** An order now goes pending, confirmed, paid. Staff press **Confirm** (the tracking link goes live), then **Sudah Dibayar** once the money is in (`paid_at`, a new "Paid" tab in the staff Orders page, migration `add_paid_status_to_orders`, which also lets PostgreSQL's status check accept `paid`). The customer's tracking page has four stamps (see the four steps above), each with its own icon, an hourglass while that step is the one being waited on and a cross when the order is cancelled. A confirmed but unpaid order shows "Menunggu bayar" and the printed receipt says Lunas once paid. The first WhatsApp message to a buyer is plain text now (the emoji arrived as a broken symbol) and ends with a picture link of the sandwich matching the order's ice cream (`public/img/marketing/product-*.jpg`); WhatsApp's `wa.me` link cannot attach a file, so the picture shows as the link preview.



**Honeypot preview.** Because the owner's IP is on the allow list, `/admin` is a plain 404 for the people who run the shop, so the trap cannot be watched there. To check it on the live site, sign in as the superadmin and open the unlisted address `/t9c-v2x/0m7e-hqb_n4/bWx6cA` (change it with `HONEYPOT_PREVIEW_PATH`). It plays the whole thing from second zero, the horror intro and then the Kewer scene, and ends at Home like the real one, but it starts no hold, writes no security record and stores nothing in the browser, so the shop stays open in your other tabs and nobody is locked out. The address is linked from nowhere and answers 404 to guests, staff and allowed addresses that are not signed in as admin (`HoneypotController::preview`, `data-preview` on the page, `store()` in `resources/js/honeypot.js` skips the browser copy of the hold). Close the tab to leave early.

**Honeypot allow list.** The owner's IP, the second admin's IP and Atmint Chicarron's IP are always on the allow list in `config/auth.php`, and `HONEYPOT_ALLOWED_IPS` (comma separated, set on the server) adds more; none of them is ever trapped or held: `/admin` is a plain 404 for them and an old hold no longer redirects them. Everyone else meets the trap as before.
