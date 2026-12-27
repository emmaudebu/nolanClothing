# NolaSharon Clothing website: how to manage your store

This guide is for the NolaSharon Clothing team. It explains the everyday jobs you can do yourselves in the website dashboard, without a developer.

> **Before launch:** some details are still waiting on you (see "Still to send us" at the end). Anything not yet confirmed is hidden from customers.

---

## 1. Logging in and passwords

- Go to **yourdomain.com/wp-admin** and log in with the username and password we give you at handover.
- **Change your password straight away:** top-right menu → **Edit Profile** → **New Password** → **Update Profile**. Use a long password and don't share it.
- **Staff accounts:** give each person their own login (**Users → Add New**). Choose the **Shop Manager** role for staff who handle products and orders; keep **Administrator** for the owner only. Delete accounts for people who leave.

## 2. Products

**Add a product:** **Products → Add New**.

1. **Name** at the top, then the **description** in the big box (fabric, fit, styling, care).
2. **Product short description** (lower down): one or two lines shown next to the price.
3. **Product data** box:
   - Choose **Variable product** for anything sold in sizes or colours.
   - **General tab:** fill in **Fabric / material**, **Fit** and **Care instructions**. These appear under "Details" on the product page; leave a box empty to hide it.
   - **Attributes tab:** add **Colour** and **Size**, pick the values, and tick **Used for variations**. Click **Save attributes**.
   - **Variations tab:** choose **Generate variations**. For each one, set the **Regular price**, optional **Sale price**, tick **Manage stock?** and enter the **Stock quantity**.
4. **Product categories** (right-hand side): tick Women, Men, etc.
5. **Product image** and **Product gallery** (right-hand side): the main photo, then extra angles and close-ups. They show as thumbnails beside the main photo (a swipe carousel on phones); shoppers can zoom and open them full screen. Use portrait photos (4:5 works best) and fill in each photo's **Alternative text** in the media library. A variation can have its own photo (Variations tab), which shows when that colour or size is chosen. The first gallery photo also appears when someone hovers over the product in the shop.
6. To show it on the homepage under **Featured Pieces**, click the star next to the product in **Products → All Products**.
7. Click **Publish**.

**Reviews** are switched off for now (no reviews or stars show). Tell us if you want them on.

**Edit prices, photos or descriptions:** **Products → All Products** → click the product → change → **Update**.

**Size guides:** go to **Products → Categories → Edit** and fill in **Size chart** with your own measurements in inches: the first line is the column names (e.g. `Size, Bust, Waist, Hips`), then one line per size (e.g. `S, 34, 28, 37`). Every product in that category then shows a **Size guide** link, with an inches/centimetres switch. A product that fits differently can have its own chart (Product data → **Inventory** tab). Until a category has a chart, its products' **Size guide** shows how to measure and an **Ask on WhatsApp** button (or Contact us) so customers can get help choosing.

**Bags and shoes:**
- Put bags in the **Bags** category and shoes in **Shoes** (you can also tick **Women** or **Men** for shoes so they show there too).
- **Shoes** use the **Shoe size** attribute (not Size): in the Attributes tab add **Colour** and **Shoe size**, tick **Used for variations**, then generate variations as usual. Customers pick a shoe size from buttons, and the shop has a **Shoe size** filter.
- **Bags** usually only need **Colour** (one variation per colour, each with its own stock).
- Fill in **Dimensions** (e.g. width × height × depth, strap drop) for bags and **Features** (e.g. strap, closure, compartments, heel height, sole) in the General tab; they show under "Details" when filled.
- **Shoe size guide:** add a size chart to the **Shoes** category (Products → Categories → Shoes → Size chart), e.g. `EU size, UK, Foot length` then one line per size. Until then, footwear shows a built-in **standard shoe size chart** (EU 35–46 with UK, US women's, US men's and foot length in cm and inches, noting that fit varies by brand), with the customer's chosen size highlighted. Your own chart replaces it as soon as you add one.
- The shoe sizes set up so far (EU 36–45) are a starting point: add or remove them in **Products → Attributes → Shoe size → Configure terms** to match what you stock.

**Sizes and colours:**
- To add a new size or colour, go to **Products → Attributes → Configure terms**.
- Each colour has a **Swatch colour** picker. This is the colour circle customers tap.
- **A photo per colour:** in the product's **Variations** tab, open each option and set its **image** to the photo of that colour. Customers then see that photo when they tap the colour on the product page, in Quick View and on the colour dots under the product in the shop (tapping a dot there also opens the product on that colour).
- Sizes show in the order you drag them into on that screen.

**Stock and sold-out items:**
- Stock goes down automatically when an order is placed.
- When a size or colour reaches 0, it is crossed out and can't be chosen.
- When every variation is at 0, the product shows **Sold out** (plus an **Ask on WhatsApp** button once your number is set).
- To mark something sold out by hand, set its stock to 0.
- To stop selling a product, set it to **Draft** or move it to **Trash**.

> **Shared stock?** If the same pieces are sold in the shops and online, agree who updates the website stock after in-store sales, so you don't sell something twice.

## 3. Orders

- **WooCommerce → Orders** lists every order. Click one to see the customer, items (with size and colour), delivery method and the **Pickup branch** if they chose store pickup.
- **Payment status:** *Processing* means paid and ready to prepare. *Pending payment* means the customer didn't finish paying. *On hold* means waiting for a manual check (e.g. bank transfer).
- **Update fulfilment:** change the status to **Completed** once delivered or collected, then click **Update**. The customer is emailed automatically.
- **Refunds:** open the order → **Refund** → enter the amount → refund via the payment gateway (Paystack) or manually.
- **"Dispatched" and "Ready for pickup" (optional):** once you've agreed how orders are fulfilled, tick **Use "Dispatched" and "Ready for pickup" order statuses** in **Appearance → Customize → NolaSharon Settings → Shop, delivery & pickup**. Staff can then set those statuses on an order, and the customer's order tracker in My Account shows the extra step. Leave it off until the process is confirmed.

### New-order alerts (email and WhatsApp)

- **Email:** every new paid or confirmed order sends a "New order" email to **Nolasharon@yahoo.com**. To change or add addresses (separate them with commas), go to **WooCommerce → Settings → Emails → New order → Recipient(s)**. If the emails don't arrive, check the Yahoo spam folder and mark one as "Not spam".
- **WhatsApp:** a WhatsApp message with the order number, total, customer, items, delivery or pickup and a link to the order. It is sent through the free **CallMeBot** service, so the order details pass through their servers. To set it up:
  1. On the phone that should get the alerts, follow the steps at **callmebot.com** (WhatsApp API): save their number in your contacts and send it the activation message they give. They reply with your **API key**.
  2. In **Appearance → Customize → NolaSharon Settings → WhatsApp order alerts**, enter that phone number (e.g. 2348012345678) and the API key, then **Publish**. A test message is sent straight away; a green or red message in wp-admin tells you whether it worked.
  3. Each order gets a note saying whether its WhatsApp alert was sent. Clearing the API key switches the alerts off.
- Unpaid attempts (a customer who leaves at the Paystack step) don't send either alert.

### Order tracking

- Customers can follow an order on the **Track your order** page (linked in the footer, My Account and order emails) with their order number (e.g. **NS-1042**) and the email used at checkout.
- **Courier details:** on an order, fill in **Shipment tracking (optional)** under the delivery address (courier name, tracking number, tracking link). They show on the tracking page once filled in.
- **Notes to the customer:** when you add an order note, choose **Note to customer** to show it in the tracking timeline (the customer is emailed too). **Private notes** are never shown to customers.

### Customer accounts

- Customers can check out as guests or create an account from **My Account** (name, email, optional phone, password). In their account they see their orders with a progress tracker, can pay for unpaid orders, re-order completed ones, and edit their delivery address and details.
- Settings live in **WooCommerce → Settings → Accounts & Privacy**. Keep "Allow customers to create an account on the My account page" and guest checkout on.
- **Password reset and welcome emails** need working email: set up **WP Mail SMTP** with your email provider before launch, then send a test.
- **Security:** install a login-protection plugin (**Wordfence** or **Limit Login Attempts Reloaded**) so repeated wrong passwords are blocked.

## 4. Branches and store locations

**Branches** in the left menu holds one entry per store. Each branch has its own tag (e.g. "Branch 1"), area, address, nearest landmark, phone, opening hours (one row per day), Google Maps link, map coordinates, pickup settings, status (Open / Opening soon / Temporarily closed) and opening date. The list shows which branches are still missing details.

- Fill in a branch and click **Publish**. It then appears on the **Store Locations** page, the homepage spotlight, the footer, the Contact page and (if pickup is on) at checkout.
- **Order** (in the "Page Attributes" box) sets the display order.
- **Area** groups branches under the filter tabs on Store Locations (tabs appear once there are two or more areas).
- **Opening hours:** fill in opens/closes for each day, tick **Closed** for days you're shut, leave a day empty if not confirmed. The page shows "Open now · closes 7:00pm" in Lagos time. Add a note like "Public holiday hours may vary" if needed.
- **New branch** (used for Ogudu) adds the "New" pill and the "Now also in…" spotlight, which always says the Ikeja stores remain open. With status **Opening soon**, the opening date shows once filled in.
- **Map:** in Google Maps, right-click the store and click the coordinates to copy them (latitude first), and use **Share → Copy link** for the Google Maps link. Branches with coordinates get a pin on the map; the map only appears once at least one branch has them. **Get directions** uses the Google Maps link, or the coordinates.
- **Photo:** the branch's **Featured image** is used in the spotlight.
- Empty fields are simply hidden on the site.

## 5. Homepage, banner and site settings

**Appearance → Customize → NolaSharon Settings**:

- **Announcement bar:** the thin strip at the very top, e.g. the Ogudu opening or a confirmed offer. Leave it empty to hide it.
- **Homepage sections:** in **Customize → NolaSharon Settings → Homepage: sections on the page**, drag the sections into any order (or use the up/down arrows) and untick any you want to hide: hero, Shop Our Collection, New Arrivals, Featured Pieces, brand introduction, store spotlight and customer trust strip. Each section has its own **Homepage:** area for its words and options:
  - **Shop Our Collection:** small label, heading, intro text and link text. Which categories show (up to four) and their order are set in **Products → Categories** ("Show on homepage" and the homepage order).
  - **New Arrivals:** heading, how many products (1–24), button text and the tinted background.
  - **Featured Pieces:** heading, which products (featured with the star, on sale, newest in stock, or products you tick in order), how many, and an optional button.
  - **Brand introduction:** small label, heading, text, two photos, two feature lines and the link text.
  - **Store spotlight:** badge, heading, text and button for the branch marked "New" (write {area} for its area, e.g. Ogudu), and whether the list of all stores shows. Keep the message that the Ikeja stores remain open.
  - Empty text hides that piece; a section with nothing to show hides itself.
- **Homepage hero:** first choose the **Hero design**: **Editorial** (light background, large picture on the right, a trust row under the buttons and a product card over the picture) or **Classic** (brown banner with a framed picture). The options below change to match. Editorial has the background colour, hero height, picture width, the **picture card height on phones** (on phones the headline and buttons sit on the picture in a rounded card, with the product card and trust row underneath), the soft fade, the trust row, and the product card (the product on the current slide, always one product, or hidden, plus its small label). Classic has the picture height (computers and phones), width, corner rounding and position. Both share the headline, text, the two buttons and the pictures. Under **Pictures to show** choose **Newest products**, **Featured products** (the star in Products), **Products I choose** (tick them in the order they should play) or **Images I upload** (drag the thumbnails to reorder), or one campaign image. Then pick the **transition effect** (or Random), the seconds on each slide (0 = no autoplay), the transition length, whether arrows, dots and the product name and price show, and the picture fit. Effect, size and position changes show instantly in the preview.
- **Brand introduction:** your short "about us" paragraph and photo.
- **Customer trust strip:** a line each for payment and delivery, once confirmed.
- **Header logo:** the logo's height and width on computers, and separately on tablets and phones (in pixels; width 0 keeps the logo's shape automatically; phones and tablets default to 68px high). Keep the phone width under about 180px. On phones the header shows only the menu button, the logo in the middle and the bag; search, Wishlist and My account are inside the menu.
- **Footer:** the logo's height and width, the line under the logo, the layout (logo left, logo right, or logo above the links), the alignment of the logo and links (left, centre, right), the four column headings (empty hides a column), the copyright text (`{year}` becomes the current year), the developer credit ("Developed with love by Ample Agency", with its link), whether the Privacy Policy and Terms links show, and the alignment of the copyright bar. Size and alignment changes show instantly in the preview. On phones the footer is simpler by design: the logo, the line under it and a row of round buttons (WhatsApp, call, email, Instagram, Facebook, TikTok, each only once it is filled in), then Shop, Help, Visit us and Contact as sections that open when tapped.
- **Contact & social:** phone, **WhatsApp number** (the WhatsApp buttons only appear once this is filled in), email, customer service hours, Instagram, Facebook and TikTok.
- **Shop, delivery & pickup:** the delivery and returns notes shown on product pages, **Enable store pickup**, the optional order statuses (see Orders), and how many days a product counts as "New".
- **Sign-in page:** the campaign photo beside the sign-in form.
- **Homepage hero:** also has the small outlined label above the headline ("NolaSharon Clothing · Lagos"); empty hides it.
- **Shop price filter bands:** the price choices in the shop filters, one per line as min-max in naira (e.g. `0-30000`, `30000-50000`, `50000-`). Set these to suit your real prices.

**Our Collections page** (`/collections/`, where every "Explore Our Collection" button leads): one large section per main product category, in the category order. It uses the same category settings as the homepage tiles: the **Thumbnail** (main photo), **Tile colour**, and **Tile subtitle** (shown as the short description; otherwise the category's own Description is used). The second, smaller photo is the newest product in that category. Subcategories appear as links. Nothing on the page itself needs editing.

**"Shop Our Collection" on the homepage** shows up to four product categories. Go to **Products → Categories → Edit** on a category: tick **Show in "Shop Our Collection"**, set **Homepage order** (1 is the big tile), pick a **Tile colour**, add an optional short **Tile subtitle**, and set the category **Thumbnail** (the tilted photo; with none set, the newest product's photo in that category is used). Sub-categories (e.g. Long Dresses under Women) can be ticked too. A category with no products yet still shows, with its Thumbnail and a "Coming soon" label. If no category is ticked, the main categories show.

**Logo:** the NolaSharon logo is built into the theme: the "NS" monogram with the Nolasharon wordmark in the header (the wordmark alone on phones and tablets), the full crest in the footer, on the sign-in page and in order emails, and the monogram as the browser-tab icon. To use a different file, upload it in **Appearance → Customize → Site Identity → Logo** (and **Site Icon** for the tab icon). For emails, set **WooCommerce → Settings → Emails → Header image**. The logo file we received is small (339 × 293 pixels); please send a high-resolution version, ideally SVG or a PNG at least 1200 pixels wide, so it stays sharp on large and high-resolution screens.

**Pages:** **Pages → All Pages** → click the page → edit → **Update**. Yellow "To confirm" notes are only visible to logged-in staff. Replace them with the real wording; customers never see them. Anything still waiting for wording is hidden from customers.

- **About Us** is built from blocks you can edit directly: click any heading, paragraph, button or photo to change it. To add a section back, click **+** → **Patterns** → **NolaSharon** (hero, our story, what we offer, our values, shopping steps, call to action). Replace the placeholder illustrations with your own photos (click the image → **Replace**). The "Come and see us in Lagos" store cards come from **Branches** automatically. A section such as "Our story" stays hidden until its wording is filled in.
- **FAQs:** **FAQs** in the left menu. The title is the question and the text box is the answer. Pick a **Topic** on the right. **Order** (Page Attributes) sets the display order within its topic. The optional **Link under the answer** box adds a link such as "Track your order →". A question whose answer still contains a "To confirm" note stays hidden from customers. Topics (**FAQs → Topics**) each have an icon and dot colour.
- **Policies** (Delivery & Shipping, Returns & Exchange, Privacy, Terms): write each section under its heading (Heading 2). The page builds the tabs, numbered "On this page" list and print view by itself. In the **Policy** box (right-hand side), fill in the effective date to show "Last updated", and tick **Wording approved by NolaSharon Clothing** once the wording is final: until then customers see a short "being updated" note, while logged-in staff see the full draft. The Privacy Policy and Terms & Conditions already contain draft wording based on how the website works; fill in the highlighted "To confirm" items and have both reviewed before approving. Which page is which is set in **Customize → NolaSharon Settings → Policy pages**. Please have the wording checked by a professional before launch.
- **Where text is saved:** page text, FAQs, branches, products, delivery fees and Customizer settings are saved in each site's own database, not in the theme. A theme update (WP Pusher) changes the design and features only, so make text changes in the live site's wp-admin. When a theme update has to bring text across (as with the policy pages and delivery fees), it does so once by itself the first time you open wp-admin, shows a green message listing what it wrote, and never overwrites text you have already written there.
- **Contact Us:** the contact cards, hours and social links come from **Contact & social** in the Customizer and only show when filled in. The form is **Fluent Forms → Contact**: you can change labels or add fields there. Messages are emailed to the business email from the Customizer (or the site admin email if that's empty) and saved under **Fluent Forms → Entries**. Spam protection: a hidden honeypot field is on. For stronger protection, create free Cloudflare Turnstile keys and add them in Fluent Forms’ **Global Settings** (Turnstile), then add the Turnstile field to the form.
- **Page not found (404):** the photo inside the "0" is set in **Customize → NolaSharon Settings → Page not found (404)**; otherwise your newest product photo is used.

### Google and sharing (SEO)

- **Homepage:** **Appearance → Customize → NolaSharon Settings → Search & sharing (SEO)** sets the homepage title and description that Google shows, and the **Sharing image** used when a page is shared on WhatsApp, Facebook or X and has no photo of its own (1200 × 630 works best; until then the logo is used).
- **Other pages, products and blog posts:** when you edit one, the **Search description** box on the right is the grey text under the link in Google (about 120–160 characters). The main pages already have one. A product without one uses its short description; a category uses its **Description** (Products → Categories), or a standard line if that's empty. Page titles show as "Page name | NolaSharon Clothing".
- **Done for you:** the bag, checkout, account, wishlist, order tracking and search results are kept out of Google, and the sitemap at **/wp-sitemap.xml** lists the pages, products and categories. Once the site is live (coming soon off), add the site to **Google Search Console** and submit that sitemap address.
- If you ever install an SEO plugin (Yoast, Rank Math, All in One SEO or SEOPress), it takes over and the theme's own settings stop being used.

### Coming soon page

Hide the shop behind an animated "coming soon" page (for example before launch, or during a big update):

- **Turn it on or off:** use **Coming soon** in the black admin bar at the top of the screen (it shows **ON** in gold while active), or **Appearance → Customize → NolaSharon Settings → Coming soon page → Show the coming soon page to visitors**.
- While it's on, **visitors** see only the coming soon page. **You and your staff**, when logged in, still see and use the normal site, and the dashboard shows a reminder. Use **Coming soon → Preview the page** to see what visitors see.
- **Edit:** the small label, headline, message, an optional **launch date and time** (shows a live countdown in Lagos time), and an optional background photo. Your WhatsApp, phone, email and social links, and your open branches, appear automatically from your other settings.
- Search engines are told the site is temporarily unavailable, so switching it on doesn't harm your Google ranking. Don't leave it on for weeks once the shop is ready.

## 6. Delivery and store pickup

- **Your delivery policy is on the site** (Delivery & Shipping and Returns & Exchange pages, the FAQs, and the delivery/returns notes on product pages). If a fee, timeline or rule changes, update the policy page and the notes in **Customize → NolaSharon Settings → Shop, delivery & pickup** so they match.
- **Checkout delivery fees** (set 2026-11-20 from your delivery information):

  | Delivery area at checkout | Fee | Shown under it |
  |---|---|---|
  | Lagos – Mainland | ₦2,500 | Ikeja, Ogudu, Yaba, Surulere, Gbagada and other mainland areas · 24–48 hours |
  | Lagos – Island | ₦3,500 | Victoria Island, Ikoyi, Lekki, Ajah · 24–48 hours |
  | Lagos – Outskirts | ₦5,000 | Ikorodu, Epe, Badagry, Ibeju-Lekki · 24–48 hours |
  | South-West states (Ogun, Oyo, Osun, Ondo, Ekiti) | ₦3,500 | 2–5 working days |
  | All other states | ₦7,500 | 2–5 working days |
  | Store pickup | Free | |

  These are filled in automatically the first time you open wp-admin after the theme update, together with the same fees on the **Delivery & Shipping Policy** page ("Delivery charges"), the FAQ "How much does delivery cost?" and the delivery note on product pages. A green "Delivery fees and policy" message confirms it. Any fee, page or answer you had already changed yourself is kept.

  The customer's **State** decides which options they see. International orders are arranged by contacting you; online checkout is Nigeria only.
- **To change a fee, name or note:** **WooCommerce → Settings → Shipping** → click the zone (*Lagos*, *South-West states* or *Other Nigerian states*) → hover the delivery option → **Edit**. Change **Method title** (the name customers see), **Cost** (numbers only, e.g. `4000`) and **Checkout note (NolaSharon)** (the small line under the name; empty hides it) → **Save**. Check it by adding something to the bag and opening Checkout.
- **To add a delivery option** (e.g. a separate fee for Abuja): in the zone, **Add shipping method** → **Flat rate**, then edit it as above. To give some states their own fee, **Add zone**, name it, pick the states under **Zone regions**, add a Flat rate, and drag the zone above *Other Nigerian states* (zones are matched from the top down).
- **The line under the delivery options** ("Delivery times start once your payment is confirmed…") is in **Customize → NolaSharon Settings → Shop, delivery & pickup → Checkout: note under the delivery options**. Empty hides it.
- If fees or times change, also update the Delivery & Shipping policy page ("Delivery charges"), the FAQ "How much does delivery cost?" (**FAQs** in the dashboard menu) and the delivery note in the Customizer so everything matches.
- **Terms checkbox:** checkout asks customers to accept the Terms & Conditions and the Returns & Exchange Policy. The Terms page is set under **WooCommerce → Settings → Advanced → Terms and conditions**.
- **Store pickup** stays off until you're ready. To turn it on:
  1. Tick **Pickup available at this branch** on each branch that offers it, and add **Pickup instructions**.
  2. Tick **Enable store pickup at checkout** in Customize → NolaSharon Settings → Shop, delivery & pickup.

  Pickup is free and offered for every state. Customers can then choose a branch at checkout. The branch appears on the order, emails and confirmation page.

## 7. Payments (Paystack)

- **WooCommerce → Settings → Payments → Paystack.** Paste your **test** keys first and place a test order. Then switch to **live** keys at launch.
- Keys come from your own Paystack dashboard. Never send them by email or WhatsApp; enter them yourselves or share them securely.
- The website never stores card details; Paystack handles them.

## 8. Discount codes (if you use them)

**Marketing → Coupons → Add coupon**: set the code, discount and expiry. Only publish offers that are approved. The coupon box on the cart and checkout is hidden for now; tell us when you want discount codes and we'll switch it on.

## 9. Reviews

Reviews are switched off for now. If you turn them on later, they are held for approval under **Products → Reviews**; approve or trash each one. Never post reviews that customers didn't write.

## 10. Backups, updates and renewals

- **Backups:** daily off-site backups via [[CONFIRM: host backups or UpdraftPlus]]. To restore, [[CONFIRM: restore steps for the chosen host]].
- **Updates:** **Dashboard → Updates** about once a month. Back up first.
- **Renewals:** domain [[CONFIRM: registrar and renewal date]], hosting [[CONFIRM: host and renewal date]], paid plugins [[CONFIRM: none so far]]. All accounts should be in NolaSharon's name.

---

## Still to send us

High-resolution logo (SVG, or PNG 1200px+) · brand story and short description · product photos, names, prices, sizes, colours, stock, care details · final categories · your shoe size range and shoe size chart · phone, WhatsApp, email, service hours, social links · each Ikeja branch and the Ogudu branch (address, landmark, hours, phone, map, pickup yes/no, Ogudu opening date) · payment gateway and methods · how long pickup orders are held · privacy and terms details · any launch offer · domain and hosting choice · whether you want a newsletter or coupons · Cloudflare Turnstile keys for the contact form (optional).
