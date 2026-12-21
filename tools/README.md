# Local seed scripts

For a local WordPress Studio site only. They create the pages, categories, store settings,
placeholder shipping zones and `[SAMPLE]` products described in `CLAUDE.md`.

```bash
mkdir -p ns-tmp && cp tools/seed-*.php ns-tmp/   # inside the Studio site folder
studio wp eval-file ns-tmp/seed-content.php
studio wp eval-file ns-tmp/seed-products.php      # needs the placeholder images in the media library; deletes ALL products first
cp -R tools/sample-images ns-tmp/
studio wp eval-file ns-tmp/seed-bags-shoes.php    # Bags/Shoes categories, Shoe size terms, 8 [SAMPLE] bags and shoes (safe to re-run)
studio wp eval-file ns-tmp/seed-client-policies.php  # client's delivery & returns policy, FAQs, snippets, pickup on
studio wp eval-file ns-tmp/seed-delivery-fees.php    # checkout delivery fees by Lagos area and region (safe to re-run)
rm -rf ns-tmp
```

Never run the content/product seeds on the live site. `seed-client-policies.php`, `seed-policy-drafts.php` and `seed-delivery-fees.php` are written so they can be run there too (`wp eval-file`). Delete every `[SAMPLE]` product and the "Sample" category before launch.

## Product imports (live site)

**All at once:** `tools/products/all-products.csv` combines every file below (78 products, 270 size/colour options). Import it with **Update existing products** ticked; products are matched by SKU, so running it again or after any of the single files updates them instead of duplicating them.

`tools/products/rhinestone-jeans-set.csv` adds the Black Tee and Blue Rhinestone Wide-Leg Jeans Set (Women → Two-Piece Sets, sizes S–XL, ₦75,000, SKU TS-19).

`tools/products/rhinestone-swirl-set.csv` adds the Black Rhinestone Swirl Two-Piece Set (Women → Two-Piece Sets, tee and wide-leg trousers, sizes S–XL, ₦80,000, SKU TS-18).

`tools/products/wine-organza-dress.csv` adds the Wine Ruffle-Hem Organza Short Dress (Women, one size, ₦60,000, SKU OD-03).

`tools/products/white-organza-gown.csv` adds the White Organza Ruffle Flare Gown (Women → Long Dresses, one size, ₦80,000, SKU LD-14).

`tools/products/red-velvet-gown.csv` adds the Red Velvet Draped Gown (Women → Long Dresses, one size, ₦70,000, SKU LD-13).

`tools/products/pink-pleated-dress.csv` adds the Pink Pleated Beaded Maxi Dress (Women → Long Dresses, one size, ₦50,000, SKU LD-12).

`tools/products/blue-petal-dress.csv` adds the Blue Petal Appliqué Maxi Dress (Women → Long Dresses, one size, ₦65,000, SKU LD-11).

`tools/products/floral-organza-dress.csv` adds the Floral Organza Ruffle Short Dress (Women, one size, ₦60,000, SKU OD-02).

`tools/products/blue-floral-dress.csv` adds the Blue Floral Beaded Maxi Dress (Women → Long Dresses, one size, ₦45,000, SKU LD-10).

`tools/products/pink-flower-set.csv` adds the Pink Flower Sequin Jeans Two-Piece Set (Women → Two-Piece Sets, white tee and flared jeans with sequin flowers, sizes S–XL, ₦80,000, SKU PF-01).

`tools/products/stone-jean-set.csv` adds the Stone Jean Two-Piece Set (Women → Two-Piece Sets, black denim shirt and wide-leg jeans with rhinestones, sizes S–XL, ₦65,000, SKU SJ-01).

`tools/products/two-piece-sets.csv` adds seventeen two-piece sets (Women → Two-Piece Sets, top and trousers or top and skirt, sizes S–XL, ₦65,000, SKUs TS-01 to TS-17).

`tools/products/denim-set.csv` adds the Denim Stone Two-Piece Set (Women → Two-Piece Sets, denim vest top and long skirt, sizes S–XL, ₦50,000, SKU DS-01).

`tools/products/tops.csv` adds eleven women's tops (Women → Tops, sizes S–XL, ₦20,000, SKUs TP-01 to TP-11). Three designs come in several colours (Sequin Heart Tee: Green, Red; 3D Flower Appliqué Tee: Blue, Orange, Red; Gold Sequin Wings Tee: Pink, Red, Black), each with its own photo. After importing, set any new swatch colours in **Products → Attributes → Colour → Configure terms**: Green `#1E9E5A`, Red `#E02424`, Blue `#2346C8`, Pink `#F4A6C0` (and Orange `#F28C38` if it is new).

`tools/products/jeans.csv` adds six women's jeans (Women → Jeans, waist sizes 26–34, ₦40,000, SKUs JN-01 to JN-06).

`tools/products/long-dresses.csv` adds nine long dresses (Women → Long Dresses, one size, ₦55,000, SKUs LD-01 to LD-09).

`tools/products/organza-short-dress.csv` adds the Organza Short Dress with Tape (Women, one size, ₦60,000, SKU OD-01).

`tools/products/short-casual-dresses.csv` adds twelve short casual dresses (Women → Short Casual Dresses, sizes S–XL at ₦50,000, SKUs CD-01 to CD-12; one duplicate photo from the client's folder left out).

`tools/products/organza-tops.csv` adds the Organza Top (Women, Orange, Mint Green, Hot Pink and Blush Pink, one size, ₦25,000, SKU OT-01) and the Green Polka-Dot Bow Blouse (Women, one size, ₦25,000, SKU PD-01). After importing, set the four new swatch colours in **Products → Attributes → Colour → Configure terms**: Orange `#F28C38`, Mint Green `#A8D8B9`, Hot Pink `#E8388A`, Blush Pink `#F4C2D0`.

`tools/products/stone-net-top.csv` adds the Stone Net Top (Women, Silver and Gold, sizes S–XL at ₦40,000, SKU ST-01; after importing, set the **Silver** swatch colour in **Products → Attributes → Colour → Configure terms → Silver**, e.g. `#C0C0C0`).

`tools/products/corporate-tops.csv` adds the seven corporate tops (Women → Corporate Tops, sizes 8, 10, 12, 14 at ₦25,000, SKUs CT-01 to CT-07). Its photos are in `tools/products/corporate-tops/` and the CSV loads them from this public repo on GitHub, so push before importing.

1. In wp-admin go to **Products → Import**, choose the CSV and click **Continue**.
2. Leave the column mapping as it is, click **Run the importer** and wait for "Import complete".
3. Go to **Products → Attributes → Size → Configure terms** and drag **8** above **10** if the sizes show out of order (new sizes have no position yet).

Running it again updates the same products (matched by SKU) instead of duplicating them, as long as "Update existing products" is ticked.
