<?php
/**
 * Central catalogue definitions for The Heritage Bling.
 *
 * Defines the 8 primary jewellery categories, relevant subcategories,
 * 4 WooCommerce global attributes, curated Style & Material collections,
 * SEO defaults, and dynamic WordPress/WooCommerce query helpers.
 *
 * Templates and filters read live taxonomy terms from WordPress; metadata
 * defined here serves as initial seed values and fallback imagery/labels.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the 8 primary jewellery categories and their subcategories.
 *
 * @return array<int, array<string, mixed>>
 */
function the_heritage_bling_category_definitions() {
	return array(
		array(
			'slug'            => 'rings',
			'name'            => 'Rings',
			'tagline'         => 'Everyday & Statement',
			'image'           => 'assets/images/jewelry/cat-rings.jpg',
			'fallback_image'  => 'assets/images/jewelry/sterling-silver.jpg',
			'description'     => 'Explore handcrafted rings from The Heritage Bling, including gemstone rings, statement rings, and adjustable designs crafted to pair effortlessly with traditional Indian and contemporary looks.',
			'seo_title'       => 'Rings – Gemstone, Statement & Adjustable | The Heritage Bling',
			'seo_description' => 'Shop handcrafted rings online at The Heritage Bling. Discover gemstone rings, statement cocktail rings, and adjustable traditional Indian & modern designs.',
			'children'        => array(
				array(
					'slug'            => 'gemstone-rings',
					'name'            => 'Gemstone Rings',
					'description'     => 'Colourful gemstone rings featuring semi-precious and finely set accent stones for daily grace and festive styling.',
					'seo_title'       => 'Gemstone Rings | The Heritage Bling',
					'seo_description' => 'Discover handcrafted gemstone rings with vibrant stones and heritage settings at The Heritage Bling.',
				),
				array(
					'slug'            => 'statement-rings',
					'name'            => 'Statement Rings',
					'description'     => 'Bold, eye-catching statement rings inspired by Rajasthani and contemporary artistry for weddings and celebrations.',
					'seo_title'       => 'Statement Rings | The Heritage Bling',
					'seo_description' => 'Shop bold statement rings inspired by Jaipur and traditional Indian jewellery at The Heritage Bling.',
				),
				array(
					'slug'            => 'adjustable-rings',
					'name'            => 'Adjustable Rings',
					'description'     => 'Comfortable free-size adjustable rings designed for easy gifting and an effortless everyday fit.',
					'seo_title'       => 'Adjustable Rings | The Heritage Bling',
					'seo_description' => 'Browse adjustable free-size rings in heritage, oxidised, and modern finishes at The Heritage Bling.',
				),
			),
		),
		array(
			'slug'            => 'earrings',
			'name'            => 'Earrings',
			'tagline'         => 'Jhumkas to Studs',
			'image'           => 'assets/images/jewelry/cat-earrings.jpg',
			'fallback_image'  => 'assets/images/jewelry/oxidised-jewellery.jpg',
			'description'     => 'Browse handcrafted earrings curated across classic jhumkas, chandbalis, studs, hoops, and drop earrings—spanning Jaipur heritage, oxidised antique finishes, and sleek modern silhouettes.',
			'seo_title'       => 'Earrings – Jhumkas, Chandbalis, Studs & Hoops | The Heritage Bling',
			'seo_description' => 'Shop traditional Indian earrings at The Heritage Bling. Explore jhumkas, chandbalis, studs, hoops, and handcrafted drop earrings.',
			'children'        => array(
				array(
					'slug'            => 'jhumkas',
					'name'            => 'Jhumkas',
					'description'     => 'Timeless bell-shaped jhumkas featuring intricate metalwork, ghungroo drops, and stone accents rooted in Indian tradition.',
					'seo_title'       => 'Jhumkas – Traditional Indian Earrings | The Heritage Bling',
					'seo_description' => 'Shop handcrafted jhumkas including oxidised, Kundan-style, and Rajasthani jhumka earrings at The Heritage Bling.',
				),
				array(
					'slug'            => 'studs',
					'name'            => 'Studs',
					'description'     => 'Refined everyday and festive stud earrings designed for lightweight comfort and effortless elegance.',
					'seo_title'       => 'Stud Earrings | The Heritage Bling',
					'seo_description' => 'Explore delicate and heritage stud earrings crafted for daily wear and festive occasions.',
				),
				array(
					'slug'            => 'hoops',
					'name'            => 'Hoops',
					'description'     => 'Minimal and textured hoop earrings blending contemporary styling with timeless metallic finishes.',
					'seo_title'       => 'Hoop Earrings | The Heritage Bling',
					'seo_description' => 'Shop modern and heritage-inspired hoop earrings in silver, gold-plated, and antique finishes.',
				),
				array(
					'slug'            => 'chandbalis',
					'name'            => 'Chandbalis',
					'description'     => 'Crescent-shaped chandbali earrings celebrating Rajasthani and Jaipur bridal heritage with luminous pearl and stone details.',
					'seo_title'       => 'Chandbalis – Rajasthani Crescent Earrings | The Heritage Bling',
					'seo_description' => 'Discover handcrafted chandbali earrings inspired by Jaipur and Rajputi heritage at The Heritage Bling.',
				),
				array(
					'slug'            => 'drop-earrings',
					'name'            => 'Drop Earrings',
					'description'     => 'Graceful drop and dangle earrings curated for evening wear, modern celebrations, and Indo-western outfits.',
					'seo_title'       => 'Drop Earrings | The Heritage Bling',
					'seo_description' => 'Browse elegant drop earrings with pearl, crystal, and gemstone accents at The Heritage Bling.',
				),
			),
		),
		array(
			'slug'            => 'necklaces',
			'name'            => 'Necklaces',
			'tagline'         => 'Chokers to Long Sets',
			'image'           => 'assets/images/jewelry/cat-necklaces.jpg',
			'fallback_image'  => 'assets/images/jewelry/german-silver.jpg',
			'description'     => 'Discover handcrafted necklaces spanning sculpted chokers, delicate pendant necklaces, statement collars, and long layered silhouettes inspired by heritage Indian craftsmanship.',
			'seo_title'       => 'Necklaces – Chokers, Pendants & Statement Sets | The Heritage Bling',
			'seo_description' => 'Shop traditional and modern necklaces online. Explore chokers, pendant necklaces, statement pieces, and long handcrafted sets.',
			'children'        => array(
				array(
					'slug'            => 'chokers',
					'name'            => 'Chokers',
					'description'     => 'Close-fitting choker necklaces in oxidised, Kundan-style, Polki-style, and antique finishes for festive and bridal elegance.',
					'seo_title'       => 'Choker Necklaces – Heritage & Festive | The Heritage Bling',
					'seo_description' => 'Explore handcrafted choker necklaces inspired by Rajputi and Jaipur jewellery traditions.',
				),
				array(
					'slug'            => 'pendant-necklaces',
					'name'            => 'Pendant Necklaces',
					'description'     => 'Delicate everyday pendant necklaces crafted for effortless layering and subtle sophistication.',
					'seo_title'       => 'Pendant Necklaces | The Heritage Bling',
					'seo_description' => 'Shop minimal and gemstone pendant necklaces crafted for everyday elegance at The Heritage Bling.',
				),
				array(
					'slug'            => 'statement-necklaces',
					'name'            => 'Statement Necklaces',
					'description'     => 'Show-stopping statement necklaces designed to anchor sarees, lehengas, and celebration silhouettes.',
					'seo_title'       => 'Statement Necklaces | The Heritage Bling',
					'seo_description' => 'Discover bold statement necklaces crafted with traditional Indian motifs and fine finishes.',
				),
				array(
					'slug'            => 'long-necklaces',
					'name'            => 'Long Necklaces',
					'description'     => 'Graceful long necklaces and Rani Haar-inspired silhouettes ideal for layering with chokers or wearing solo.',
					'seo_title'       => 'Long Necklaces & Layered Sets | The Heritage Bling',
					'seo_description' => 'Browse long heritage necklaces and festive rani haar-inspired styles at The Heritage Bling.',
				),
			),
		),
		array(
			'slug'            => 'bracelets',
			'name'            => 'Bracelets',
			'tagline'         => 'Chains, Cuffs & Charms',
			'image'           => 'assets/images/jewelry/cat-bracelets.jpg',
			'fallback_image'  => 'assets/images/jewelry/fashion-jewellery.jpg',
			'description'     => 'Style your wrists with handcrafted chain bracelets, sculptural cuff bracelets, and delicate charm designs across fine silver, brass, and antique finishes.',
			'seo_title'       => 'Bracelets – Chain, Cuff & Charm Styles | The Heritage Bling',
			'seo_description' => 'Shop handcrafted bracelets at The Heritage Bling. Discover chain bracelets, cuff bracelets, and charm styles in silver and antique finishes.',
			'children'        => array(
				array(
					'slug'            => 'chain-bracelets',
					'name'            => 'Chain Bracelets',
					'description'     => 'Lightweight chain bracelets designed for daily comfort, stacking, and refined minimalist styling.',
					'seo_title'       => 'Chain Bracelets | The Heritage Bling',
					'seo_description' => 'Explore delicate chain bracelets in silver, gold-plated, and contemporary styles.',
				),
				array(
					'slug'            => 'cuff-bracelets',
					'name'            => 'Cuff Bracelets',
					'description'     => 'Open-ended cuff bracelets with carved heritage motifs and sculptural contemporary finishes.',
					'seo_title'       => 'Cuff Bracelets | The Heritage Bling',
					'seo_description' => 'Shop handcrafted engraved and antique cuff bracelets at The Heritage Bling.',
				),
				array(
					'slug'            => 'charm-bracelets',
					'name'            => 'Charm Bracelets',
					'description'     => 'Playful yet refined charm bracelets featuring subtle drops, pearls, and meaningful motifs.',
					'seo_title'       => 'Charm Bracelets | The Heritage Bling',
					'seo_description' => 'Discover dainty charm bracelets perfect for gifting and everyday styling.',
				),
			),
		),
		array(
			'slug'            => 'anklets',
			'name'            => 'Anklets',
			'tagline'         => 'Payal & Fine Chains',
			'image'           => 'assets/images/jewelry/cat-anklets.jpg',
			'fallback_image'  => 'assets/images/jewelry/sterling-silver.jpg',
			'description'     => 'Step into heritage grace with handcrafted anklets—from traditional payals adorned with delicate ghungroos to dainty chain anklets and bold festive pairs.',
			'seo_title'       => 'Anklets & Traditional Payals | The Heritage Bling',
			'seo_description' => 'Shop handcrafted anklets online at The Heritage Bling. Discover traditional Indian payals, chain anklets, and statement designs.',
			'children'        => array(
				array(
					'slug'            => 'traditional-anklets',
					'name'            => 'Traditional Anklets',
					'description'     => 'Classic Indian payal silhouettes accented with carved links and delicate ghungroo chimes.',
					'seo_title'       => 'Traditional Anklets (Payal) | The Heritage Bling',
					'seo_description' => 'Explore traditional Indian payal anklets in silver and antique oxidised finishes.',
				),
				array(
					'slug'            => 'chain-anklets',
					'name'            => 'Chain Anklets',
					'description'     => 'Minimal chain anklets designed for effortless everyday wear and contemporary charm.',
					'seo_title'       => 'Chain Anklets | The Heritage Bling',
					'seo_description' => 'Shop fine chain anklets crafted for lightweight daily styling at The Heritage Bling.',
				),
				array(
					'slug'            => 'statement-anklets',
					'name'            => 'Statement Anklets',
					'description'     => 'Intricately detailed bridal and festive statement anklets built to stand out.',
					'seo_title'       => 'Statement Anklets | The Heritage Bling',
					'seo_description' => 'Discover ornate statement anklets curated for weddings and festive occasions.',
				),
			),
		),
		array(
			'slug'            => 'bangles',
			'name'            => 'Bangles',
			'tagline'         => 'Kada & Heritage Stacks',
			'image'           => 'assets/images/jewelry/cat-bangles.jpg',
			'fallback_image'  => 'assets/images/jewelry/hero-jewelry.jpg',
			'description'     => 'Curate iconic wrist stacks with handcrafted kadas, traditional Indian bangles, and designer bangle sets crafted across oxidised, antique gold, and silver finishes.',
			'seo_title'       => 'Bangles – Kada, Traditional & Designer Sets | The Heritage Bling',
			'seo_description' => 'Shop handcrafted bangles online at The Heritage Bling. Explore carved kadas, traditional bangles, and designer festive sets.',
			'children'        => array(
				array(
					'slug'            => 'kada',
					'name'            => 'Kada',
					'description'     => 'Sculptural openable and slip-on kadas showcasing intricate carving, stone detailing, and regal proportions.',
					'seo_title'       => 'Kada Bangles – Heritage & Oxidised | The Heritage Bling',
					'seo_description' => 'Discover handcrafted Rajasthani and oxidised kada bangles at The Heritage Bling.',
				),
				array(
					'slug'            => 'traditional-bangles',
					'name'            => 'Traditional Bangles',
					'description'     => 'Timeless Indian bangle designs crafted to complement bridal trousseaus, sarees, and festive kurtas.',
					'seo_title'       => 'Traditional Bangles | The Heritage Bling',
					'seo_description' => 'Shop traditional Indian bangles in antique, gold-plated, and silver finishes.',
				),
				array(
					'slug'            => 'designer-bangles',
					'name'            => 'Designer Bangles',
					'description'     => 'Contemporary designer bangles featuring pearls, crystals, and refined modern detailing.',
					'seo_title'       => 'Designer Bangles | The Heritage Bling',
					'seo_description' => 'Explore curated designer bangles blending heritage craft with modern elegance.',
				),
			),
		),
		array(
			'slug'            => 'hairpins',
			'name'            => 'Hairpins',
			'tagline'         => 'Bridal & Juda Accents',
			'image'           => 'assets/images/jewelry/cat-hairpins.jpg',
			'fallback_image'  => 'assets/images/jewelry/style-turkish.jpg',
			'description'     => 'Elevate buns, braids, and festive updos with decorative hairpins and traditional Indian hair accessories finished with pearls, crystals, and floral metalwork.',
			'seo_title'       => 'Hairpins & Traditional Hair Accessories | The Heritage Bling',
			'seo_description' => 'Shop decorative hairpins, juda pins, and traditional Indian hair accessories at The Heritage Bling.',
			'children'        => array(
				array(
					'slug'            => 'decorative-hairpins',
					'name'            => 'Decorative Hairpins',
					'description'     => 'Delicate pearl, floral, and crystal-accented hairpins crafted for weddings, parties, and effortless styling.',
					'seo_title'       => 'Decorative Hairpins | The Heritage Bling',
					'seo_description' => 'Browse decorative pearl and stone hairpins for festive hairstyles and gifting.',
				),
				array(
					'slug'            => 'traditional-hair-accessories',
					'name'            => 'Traditional Hair Accessories',
					'description'     => 'Ornate heritage juda pins and bridal hair ornaments inspired by classical Indian artistry.',
					'seo_title'       => 'Traditional Hair Accessories | The Heritage Bling',
					'seo_description' => 'Discover handcrafted traditional Indian hair accessories at The Heritage Bling.',
				),
			),
		),
		array(
			'slug'            => 'armlets',
			'name'            => 'Armlets',
			'tagline'         => 'Bajuband & Regal Forms',
			'image'           => 'assets/images/jewelry/cat-armlets.jpg',
			'fallback_image'  => 'assets/images/jewelry/oxidised-jewellery.jpg',
			'description'     => 'Embrace royal Rajasthani heritage with handcrafted armlets, including classic bajuband silhouettes, traditional engraved armlets, and bold bridal statement pieces.',
			'seo_title'       => 'Armlets & Rajasthani Bajuband | The Heritage Bling',
			'seo_description' => 'Shop traditional armlets and Rajasthani bajuband online at The Heritage Bling. Handcrafted heritage styles for weddings and festivals.',
			'children'        => array(
				array(
					'slug'            => 'bajuband',
					'name'            => 'Bajuband',
					'description'     => 'Regal Rajputi and Rajasthani bajuband designs adorned with intricate carvings, stone work, and delicate pearl drops.',
					'seo_title'       => 'Bajuband – Traditional Rajputi Armlets | The Heritage Bling',
					'seo_description' => 'Discover handcrafted bajuband armlets inspired by Rajasthani royal heritage.',
				),
				array(
					'slug'            => 'traditional-armlets',
					'name'            => 'Traditional Armlets',
					'description'     => 'Classic heritage armlets styled for cultural celebrations, temple events, and bridal sarees.',
					'seo_title'       => 'Traditional Armlets | The Heritage Bling',
					'seo_description' => 'Explore traditional Indian armlets crafted with timeless antique detailing.',
				),
				array(
					'slug'            => 'statement-armlets',
					'name'            => 'Statement Armlets',
					'description'     => 'Distinctive statement armlets uniting bold metalwork with modern celebration glamour.',
					'seo_title'       => 'Statement Armlets | The Heritage Bling',
					'seo_description' => 'Shop handcrafted statement armlets for festive and contemporary styling.',
				),
			),
		),
	);
}

/**
 * Returns the 4 global WooCommerce attribute definitions and their terms.
 *
 * Strictly separates Material, Finish, Style / Design, and Stone / Embellishment.
 *
 * @return array<string, array<string, mixed>>
 */
function the_heritage_bling_attribute_definitions() {
	return array(
		'material' => array(
			'label' => 'Material',
			'terms' => array(
				array(
					'slug'            => '925-sterling-silver',
					'name'            => '925 Sterling Silver',
					'tagline'         => 'Fine 925 Silver',
					'image'           => 'assets/images/jewelry/sterling-silver.jpg',
					'description'     => 'Explore fine 925 sterling silver jewellery across rings, earrings, necklaces, bracelets, and anklets—crafted for timeless everyday elegance and heirloom gifting.',
					'seo_title'       => '925 Sterling Silver Jewellery | The Heritage Bling',
					'seo_description' => 'Shop curated 925 sterling silver jewellery at The Heritage Bling. Discover rings, earrings, bracelets, chains, and everyday fine silver pieces.',
				),
				array(
					'slug'            => 'brass',
					'name'            => 'Brass',
					'tagline'         => 'Warm Artisan Metal',
					'image'           => 'assets/images/jewelry/material-brass.jpg',
					'description'     => 'Discover handcrafted brass jewellery prized by Indian artisans for its rich warmth, intricate carving potential, and lasting sculptural character.',
					'seo_title'       => 'Brass Jewellery – Handcrafted Indian Designs | The Heritage Bling',
					'seo_description' => 'Browse handcrafted brass jewellery with gold-plated, antique, and traditional finishes at The Heritage Bling.',
				),
				array(
					'slug'            => 'german-silver',
					'name'            => 'German Silver',
					'tagline'         => 'Artisan Heritage Alloy',
					'image'           => 'assets/images/jewelry/german-silver.jpg',
					'description'     => 'Shop handcrafted German silver jewellery featuring chokers, kadas, jhumkas, and bold tribal-inspired silhouettes. Note: German silver is a silver-toned alloy and is distinct from 925 sterling silver.',
					'seo_title'       => 'German Silver Jewellery | The Heritage Bling',
					'seo_description' => 'Explore artisan German silver chokers, earrings, bangles, and necklaces at The Heritage Bling. Distinct handcrafted heritage jewellery.',
				),
				array(
					'slug'            => 'other-metal-alloys',
					'name'            => 'Other Metal Alloys',
					'tagline'         => 'Fashion Metals',
					'image'           => 'assets/images/jewelry/fashion-jewellery.jpg',
					'description'     => 'Contemporary fashion jewellery crafted from lightweight metal alloys for comfortable, expressive festive and everyday styling.',
					'seo_title'       => 'Alloy Fashion Jewellery | The Heritage Bling',
					'seo_description' => 'Shop lightweight metal alloy fashion jewellery across earrings, rings, necklaces, and statement accessories.',
				),
			),
		),
		'finish'   => array(
			'label' => 'Finish',
			'terms' => array(
				array(
					'slug'            => 'oxidised',
					'name'            => 'Oxidised',
					'tagline'         => 'Antique Oxidised Finish',
					'image'           => 'assets/images/jewelry/oxidised-jewellery.jpg',
					'description'     => 'Discover antique-finish oxidised jewellery across jhumkas, chandbalis, chokers, kadas, and anklets—bringing depth and character to carved motifs across multiple base metals.',
					'seo_title'       => 'Oxidised Jewellery – Antique Finish | The Heritage Bling',
					'seo_description' => 'Shop oxidised finish jewellery online at The Heritage Bling. Explore antique-finish jhumkas, necklaces, rings, bangles, and traditional Indian styles.',
				),
				array(
					'slug'            => 'gold-plated',
					'name'            => 'Gold Plated',
					'description'     => 'Luminous gold-plated jewellery finishes crafted for festive warmth and celebration styling.',
					'seo_title'       => 'Gold Plated Jewellery | The Heritage Bling',
					'seo_description' => 'Browse gold-plated handcrafted jewellery across heritage and modern silhouettes at The Heritage Bling.',
				),
				array(
					'slug'            => 'rose-gold-plated',
					'name'            => 'Rose Gold Plated',
					'description'     => 'Soft rose-gold-plated accents designed for contemporary celebrations and subtle modern romance.',
					'seo_title'       => 'Rose Gold Plated Jewellery | The Heritage Bling',
					'seo_description' => 'Shop rose gold plated jewellery in delicate contemporary and fusion styles.',
				),
				array(
					'slug'            => 'silver-finish',
					'name'            => 'Silver Finish',
					'description'     => 'Bright polished silver-finish jewellery offering crisp versatility for everyday and evening wear.',
					'seo_title'       => 'Silver Finish Jewellery | The Heritage Bling',
					'seo_description' => 'Explore bright silver-finish rings, earrings, necklaces, and bracelets at The Heritage Bling.',
				),
				array(
					'slug'            => 'antique-finish',
					'name'            => 'Antique Finish',
					'description'     => 'Heirloom-inspired antique finishes with softly muted patina that highlight handcrafted engravings.',
					'seo_title'       => 'Antique Finish Jewellery | The Heritage Bling',
					'seo_description' => 'Discover antique-finish traditional Indian and Rajasthani-inspired jewellery at The Heritage Bling.',
				),
			),
		),
		'style'    => array(
			'label' => 'Style / Design',
			'terms' => array(
				array(
					'slug'            => 'jaipur-jewellery',
					'name'            => 'Jaipur Jewellery',
					'tagline'         => 'Pink City Inspired',
					'image'           => 'assets/images/jewelry/style-jaipur.jpg',
					'fallback_image'  => 'assets/images/jewelry/style-turkish.jpg',
					'description'     => 'Explore Jaipur jewellery inspired by Rajasthan’s rich heritage of vibrant enamel accents, floral artistry, and regal silhouettes across earrings, necklaces, rings, and bangles. Represents design inspiration rather than manufacturing origin.',
					'seo_title'       => 'Jaipur Jewellery – Rajasthani Inspired Designs | The Heritage Bling',
					'seo_description' => 'Shop Jaipur jewellery online at The Heritage Bling. Discover Rajasthani-inspired handcrafted rings, jhumkas, chokers, and gemstone jewellery.',
				),
				array(
					'slug'            => 'rajputi-jewellery',
					'name'            => 'Rajputi Jewellery',
					'tagline'         => 'Royal Heritage',
					'image'           => 'assets/images/jewelry/style-rajputi.jpg',
					'fallback_image'  => 'assets/images/jewelry/oxidised-jewellery.jpg',
					'description'     => 'Celebrate regal Rajasthani aesthetics with Rajputi-inspired chokers, bajuband armlets, chandbalis, and ornate festive sets adorned with delicate pearl and stone detailing.',
					'seo_title'       => 'Rajputi Jewellery – Royal Rajasthani Styles | The Heritage Bling',
					'seo_description' => 'Explore Rajputi jewellery inspired by royal Rajasthani heritage. Shop bajuband, chokers, chandbalis, and traditional Indian jewellery.',
				),
				array(
					'slug'            => 'kundan-jewellery',
					'name'            => 'Kundan Jewellery',
					'tagline'         => 'Classic Foil-Set Craft',
					'image'           => 'assets/images/jewelry/style-kundan.jpg',
					'fallback_image'  => 'assets/images/jewelry/fashion-jewellery.jpg',
					'description'     => 'Browse Kundan-inspired jewellery showcasing luminous stone settings, antique tones, and pearl finishes across bridal chokers, earrings, rings, and hair accessories.',
					'seo_title'       => 'Kundan Jewellery – Traditional Indian Sets | The Heritage Bling',
					'seo_description' => 'Shop Kundan jewellery online at The Heritage Bling. Traditional Indian chokers, earrings, and festive sets crafted for timeless grace.',
				),
				array(
					'slug'            => 'polki-jewellery',
					'name'            => 'Polki Jewellery',
					'tagline'         => 'Luminous Bridal Aesthetic',
					'image'           => 'assets/images/jewelry/style-polki.jpg',
					'fallback_image'  => 'assets/images/jewelry/hero-jewelry.jpg',
					'description'     => 'Discover Polki-style jewellery curated for soft luminous sparkle and timeless Indian elegance across necklaces, statement earrings, bangles, and cocktail rings.',
					'seo_title'       => 'Polki Jewellery – Bridal & Festive Designs | The Heritage Bling',
					'seo_description' => 'Explore Polki-inspired jewellery at The Heritage Bling. Handcrafted necklaces, chandbalis, and statement pieces for celebrations.',
				),
				array(
					'slug'            => 'turkish-jewellery',
					'name'            => 'Turkish Jewellery',
					'tagline'         => 'Filigree & Boho-Regal',
					'image'           => 'assets/images/jewelry/style-turkish.jpg',
					'description'     => 'Discover Turkish-inspired jewellery celebrating intricate filigree detailing, rich jewel-toned accents, and vintage silhouettes. Represents design inspiration rather than manufacturing origin.',
					'seo_title'       => 'Turkish Jewellery – Filigree & Statement Styles | The Heritage Bling',
					'seo_description' => 'Shop Turkish-inspired jewellery featuring filigree work and vibrant accents across earrings, rings, and necklaces at The Heritage Bling.',
				),
				array(
					'slug'            => 'korean-jewellery',
					'name'            => 'Korean Jewellery',
					'tagline'         => 'Minimal & Chic',
					'image'           => 'assets/images/jewelry/style-korean.jpg',
					'fallback_image'  => 'assets/images/jewelry/sterling-silver.jpg',
					'description'     => 'Shop Korean-inspired fashion jewellery featuring dainty pearls, sleek sculptural forms, and modern minimal layers for effortless everyday styling. Represents design inspiration rather than manufacturing origin.',
					'seo_title'       => 'Korean Jewellery – Minimal Modern Designs | The Heritage Bling',
					'seo_description' => 'Explore Korean-inspired dainty earrings, pearl drops, minimalist necklaces, and contemporary rings at The Heritage Bling.',
				),
				array(
					'slug'            => 'traditional-indian',
					'name'            => 'Traditional Indian',
					'tagline'         => 'Timeless Classics',
					'image'           => 'assets/images/jewelry/hero-jewelry.jpg',
					'description'     => 'Classic traditional Indian jewellery motifs curated for weddings, pujas, festivals, and cherished cultural celebrations.',
					'seo_title'       => 'Traditional Indian Jewellery | The Heritage Bling',
					'seo_description' => 'Shop traditional Indian jewellery including jhumkas, payals, chokers, kadas, and bajubands at The Heritage Bling.',
				),
				array(
					'slug'            => 'contemporary-modern',
					'name'            => 'Contemporary / Modern',
					'tagline'         => 'Effortless Everyday',
					'image'           => 'assets/images/jewelry/fashion-jewellery.jpg',
					'description'     => 'Clean, modern jewellery silhouettes designed to transition smoothly from workday minimalism to evening celebrations.',
					'seo_title'       => 'Contemporary & Modern Jewellery | The Heritage Bling',
					'seo_description' => 'Discover contemporary and modern jewellery crafted for versatile everyday and party styling.',
				),
			),
		),
		'stone'    => array(
			'label' => 'Stone / Embellishment',
			'terms' => array(
				array(
					'slug'            => 'natural-semi-precious-stones',
					'name'            => 'Natural Semi-Precious Stones',
					'description'     => 'Pieces accented with natural semi-precious stones offering unique organic colour and sheen.',
					'seo_title'       => 'Natural Semi-Precious Stone Jewellery | The Heritage Bling',
					'seo_description' => 'Explore gemstone jewellery featuring natural semi-precious stones in handcrafted settings.',
				),
				array(
					'slug'            => 'kundan',
					'name'            => 'Kundan',
					'description'     => 'Jewellery featuring Kundan-style foil-set embellishments for classic Indian radiance.',
					'seo_title'       => 'Kundan Embellishment Jewellery | The Heritage Bling',
					'seo_description' => 'Discover jewellery crafted with Kundan-style embellishments across necklaces, earrings, and rings.',
				),
				array(
					'slug'            => 'polki',
					'name'            => 'Polki',
					'description'     => 'Jewellery embellished with Polki-style uncut-look stones for luminous festive depth.',
					'seo_title'       => 'Polki Embellishment Jewellery | The Heritage Bling',
					'seo_description' => 'Shop jewellery featuring Polki-style stone embellishments at The Heritage Bling.',
				),
				array(
					'slug'            => 'crystal',
					'name'            => 'Crystal',
					'description'     => 'Faceted crystal accents that add crisp light-catching sparkle to modern and festive pieces.',
					'seo_title'       => 'Crystal Jewellery | The Heritage Bling',
					'seo_description' => 'Browse crystal-embellished earrings, rings, bracelets, and necklaces at The Heritage Bling.',
				),
				array(
					'slug'            => 'pearl',
					'name'            => 'Pearl',
					'description'     => 'Timeless pearl drops, borders, and clusters bringing soft elegance across heritage and minimal silhouettes.',
					'seo_title'       => 'Pearl Jewellery | The Heritage Bling',
					'seo_description' => 'Discover pearl-accented chandbalis, chokers, hairpins, and modern dainty earrings.',
				),
				array(
					'slug'            => 'artificial-stones',
					'name'            => 'Artificial Stones',
					'description'     => 'Vibrant fashion and imitation stones including American Diamond-style and coloured glass accents.',
					'seo_title'       => 'Artificial Stone Fashion Jewellery | The Heritage Bling',
					'seo_description' => 'Shop fashion jewellery with finely cut artificial and coloured stones at The Heritage Bling.',
				),
			),
		),
	);
}

/**
 * Featured Style slugs shown in the primary "Shop by Style" sections and navigation.
 *
 * @return string[]
 */
function the_heritage_bling_featured_style_slugs() {
	return array(
		'jaipur-jewellery',
		'rajputi-jewellery',
		'kundan-jewellery',
		'polki-jewellery',
		'turkish-jewellery',
		'korean-jewellery',
	);
}

/**
 * Definitions for the 4 curated "Shop by Material" collection routes.
 *
 * Note: Oxidised Jewellery intentionally queries `pa_finish = oxidised`
 * because oxidised is a finish, not a material.
 *
 * @return array<int, array<string, string>>
 */
function the_heritage_bling_material_collection_definitions() {
	return array(
		array(
			'slug'     => '925-sterling-silver',
			'taxonomy' => 'pa_material',
			'term'     => '925-sterling-silver',
			'name'     => '925 Sterling Silver',
			'tagline'  => 'Fine 925 Silver',
			'image'    => 'assets/images/jewelry/sterling-silver.jpg',
		),
		array(
			'slug'     => 'german-silver',
			'taxonomy' => 'pa_material',
			'term'     => 'german-silver',
			'name'     => 'German Silver',
			'tagline'  => 'Artisan Heritage Alloy',
			'image'    => 'assets/images/jewelry/german-silver.jpg',
		),
		array(
			'slug'           => 'brass',
			'taxonomy'       => 'pa_material',
			'term'           => 'brass',
			'name'           => 'Brass',
			'tagline'        => 'Warm Artisan Metal',
			'image'          => 'assets/images/jewelry/material-brass.jpg',
			'fallback_image' => 'assets/images/jewelry/fashion-jewellery.jpg',
		),
		array(
			'slug'     => 'oxidised-jewellery',
			'taxonomy' => 'pa_finish',
			'term'     => 'oxidised',
			'name'     => 'Oxidised Jewellery',
			'tagline'  => 'Antique Finish',
			'image'    => 'assets/images/jewelry/oxidised-jewellery.jpg',
		),
	);
}

/**
 * Helper to look up seeded metadata for a taxonomy term slug.
 *
 * @param string $taxonomy Taxonomy name.
 * @param string $slug     Term slug.
 * @return array<string, mixed>|null
 */
function the_heritage_bling_get_term_default_meta( $taxonomy, $slug ) {
	if ( 'product_cat' === $taxonomy ) {
		foreach ( the_heritage_bling_category_definitions() as $cat ) {
			if ( $cat['slug'] === $slug ) {
				return $cat;
			}
			foreach ( $cat['children'] as $child ) {
				if ( $child['slug'] === $slug ) {
					$child['image'] = $cat['image'];
					return $child;
				}
			}
		}
		return null;
	}

	if ( 0 === strpos( $taxonomy, 'pa_' ) ) {
		$attr_key = substr( $taxonomy, 3 );
		$attrs    = the_heritage_bling_attribute_definitions();
		if ( isset( $attrs[ $attr_key ]['terms'] ) ) {
			foreach ( $attrs[ $attr_key ]['terms'] as $term_def ) {
				if ( $term_def['slug'] === $slug ) {
					return $term_def;
				}
			}
		}
	}

	return null;
}

/**
 * Resolves the image URL for a term (uploaded thumbnail first, then theme asset fallback).
 *
 * @param WP_Term|null $term           Term object.
 * @param string       $fallback_asset Theme-relative image path.
 * @return string
 */
function the_heritage_bling_term_image_url( $term, $fallback_asset = 'assets/images/jewelry/hero-jewelry.jpg', $secondary_fallback = '' ) {
	if ( $term instanceof WP_Term ) {
		$thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
		if ( $thumb_id ) {
			$uploaded = wp_get_attachment_image_url( (int) $thumb_id, 'large' );
			if ( $uploaded ) {
				return $uploaded;
			}
		}
	}

	$relative = ltrim( (string) $fallback_asset, '/' );
	if ( $relative && file_exists( get_stylesheet_directory() . '/' . $relative ) ) {
		return get_stylesheet_directory_uri() . '/' . $relative;
	}

	$secondary = ltrim( (string) $secondary_fallback, '/' );
	if ( $secondary && file_exists( get_stylesheet_directory() . '/' . $secondary ) ) {
		return get_stylesheet_directory_uri() . '/' . $secondary;
	}

	return get_stylesheet_directory_uri() . '/assets/images/jewelry/hero-jewelry.jpg';
}

/**
 * Returns the 8 primary categories enriched with live WooCommerce product_cat terms.
 *
 * @param bool $include_extra Include any additional top-level admin-created categories.
 * @return array<int, array<string, mixed>>
 */
function the_heritage_bling_get_primary_categories( $include_extra = false ) {
	$defs          = the_heritage_bling_category_definitions();
	$terms_by_slug = array();

	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => false,
			)
		);

		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( 'uncategorized' === $term->slug ) {
					continue;
				}
				$terms_by_slug[ $term->slug ] = $term;
			}
		}
	}

	$results = array();

	foreach ( $defs as $def ) {
		$slug = $def['slug'];
		$term = isset( $terms_by_slug[ $slug ] ) ? $terms_by_slug[ $slug ] : null;
		unset( $terms_by_slug[ $slug ] );

		$url = home_url( '/product-category/' . $slug . '/' );
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			if ( ! is_wp_error( $term_link ) ) {
				$url = $term_link;
			}
		}

		// Only return non-empty child subcategories so navigation/cards stay clean.
		$children = array();
		if ( $term instanceof WP_Term && taxonomy_exists( 'product_cat' ) ) {
			$child_terms = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'parent'     => $term->term_id,
					'hide_empty' => true,
				)
			);
			if ( ! is_wp_error( $child_terms ) ) {
				foreach ( $child_terms as $child ) {
					$child_link = get_term_link( $child );
					if ( ! is_wp_error( $child_link ) ) {
						$children[] = array(
							'name'  => $child->name,
							'slug'  => $child->slug,
							'count' => (int) $child->count,
							'url'   => $child_link,
						);
					}
				}
			}
		}

		$results[] = array(
			'term_id'     => $term instanceof WP_Term ? (int) $term->term_id : 0,
			'name'        => $term instanceof WP_Term ? $term->name : $def['name'],
			'slug'        => $slug,
			'tagline'     => $def['tagline'],
			'description' => ( $term instanceof WP_Term && ! empty( $term->description ) ) ? $term->description : $def['description'],
			'image_url'   => the_heritage_bling_term_image_url( $term, $def['image'], isset( $def['fallback_image'] ) ? $def['fallback_image'] : '' ),
			'url'         => $url,
			'count'       => $term instanceof WP_Term ? (int) $term->count : 0,
			'children'    => $children,
		);
	}

	if ( $include_extra ) {
		foreach ( $terms_by_slug as $term ) {
			$term_link = get_term_link( $term );
			$results[] = array(
				'term_id'     => (int) $term->term_id,
				'name'        => $term->name,
				'slug'        => $term->slug,
				'tagline'     => __( 'Signature Collection', 'the-heritage-bling' ),
				'description' => $term->description,
				'image_url'   => the_heritage_bling_term_image_url( $term ),
				'url'         => is_wp_error( $term_link ) ? home_url( '/product-category/' . $term->slug . '/' ) : $term_link,
				'count'       => (int) $term->count,
				'children'    => array(),
			);
		}
	}

	return $results;
}

/**
 * Returns curated Style collections backed dynamically by pa_style terms.
 *
 * @param bool $featured_only Whether to limit to the 6 headline styles.
 * @return array<int, array<string, mixed>>
 */
function the_heritage_bling_get_style_collections( $featured_only = true ) {
	$featured_slugs = the_heritage_bling_featured_style_slugs();
	$attrs          = the_heritage_bling_attribute_definitions();
	$defaults_map   = array();

	foreach ( $attrs['style']['terms'] as $def ) {
		$defaults_map[ $def['slug'] ] = $def;
	}

	$terms_by_slug = array();
	if ( taxonomy_exists( 'pa_style' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'pa_style',
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$terms_by_slug[ $term->slug ] = $term;
			}
		}
	}

	$ordered_slugs = $featured_only
		? $featured_slugs
		: array_values( array_unique( array_merge( $featured_slugs, array_keys( $terms_by_slug ) ) ) );

	$results = array();
	foreach ( $ordered_slugs as $slug ) {
		$term = isset( $terms_by_slug[ $slug ] ) ? $terms_by_slug[ $slug ] : null;
		$def  = isset( $defaults_map[ $slug ] ) ? $defaults_map[ $slug ] : null;

		if ( ! $term && ! $def ) {
			continue;
		}

		$results[] = array(
			'term_id'     => $term instanceof WP_Term ? (int) $term->term_id : 0,
			'name'        => $term instanceof WP_Term ? $term->name : $def['name'],
			'slug'        => $slug,
			'tagline'     => ( $def && ! empty( $def['tagline'] ) ) ? $def['tagline'] : __( 'Design Style', 'the-heritage-bling' ),
			'description' => ( $term instanceof WP_Term && ! empty( $term->description ) ) ? $term->description : ( $def ? $def['description'] : '' ),
			'image_url'   => the_heritage_bling_term_image_url(
				$term,
				$def && ! empty( $def['image'] ) ? $def['image'] : 'assets/images/jewelry/hero-jewelry.jpg',
				$def && ! empty( $def['fallback_image'] ) ? $def['fallback_image'] : ''
			),
			'url'         => home_url( '/shop-by-style/' . $slug . '/' ),
			'count'       => $term instanceof WP_Term ? (int) $term->count : 0,
		);
	}

	return $results;
}

/**
 * Returns curated Material collections backed dynamically by pa_material (and pa_finish=oxidised).
 *
 * @return array<int, array<string, mixed>>
 */
function the_heritage_bling_get_material_collections() {
	$defs    = the_heritage_bling_material_collection_definitions();
	$results = array();

	foreach ( $defs as $def ) {
		$term = taxonomy_exists( $def['taxonomy'] ) ? get_term_by( 'slug', $def['term'], $def['taxonomy'] ) : false;
		$meta = the_heritage_bling_get_term_default_meta( $def['taxonomy'], $def['term'] );

		$results[] = array(
			'term_id'     => $term instanceof WP_Term ? (int) $term->term_id : 0,
			'taxonomy'    => $def['taxonomy'],
			'term_slug'   => $def['term'],
			'name'        => $def['name'],
			'slug'        => $def['slug'],
			'tagline'     => $def['tagline'],
			'description' => ( $term instanceof WP_Term && ! empty( $term->description ) ) ? $term->description : ( $meta ? $meta['description'] : '' ),
			'image_url'   => the_heritage_bling_term_image_url(
				$term instanceof WP_Term ? $term : null,
				$def['image'],
				isset( $def['fallback_image'] ) ? $def['fallback_image'] : ''
			),
			'url'         => home_url( '/shop-by-material/' . $def['slug'] . '/' ),
			'count'       => $term instanceof WP_Term ? (int) $term->count : 0,
		);
	}

	return $results;
}
