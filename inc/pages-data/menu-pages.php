<?php
/**
 * Pages behind the header menu items "Fire Suppression" and "Who We Serve" (Info Page template).
 * Copy and imagery follow the company's existing pages for each.
 */

if (!defined('ABSPATH')) exit;

$fire = fn($file) => 'wp-content/themes/competitive-choice/assets/images/fire/' . $file;
$who = fn($file) => 'wp-content/themes/competitive-choice/assets/images/who/' . $file;
$shop_fclx = 'link:fclx_extinguisher';

return [
    'fire-suppression' => [
        'title' => 'Fire Suppression', 'parent' => '', 'template' => 'info', 'order' => 20,
        'content' => [
            'seo' => [
                'title' => 'Lithium-Ion Battery Fire Suppression | FCL-X | Competitive Choice',
                'description' => 'FCL-X lithium-ion fire suppression: extinguishers, bulk and recharge, and municipal and industrial agent. PFAS-free and water-based, for fires water alone cannot stop.',
                'og_title' => 'Lithium-Ion Fire Suppression | Competitive Choice',
                'og_description' => 'FCL-X penetrates the battery, cools and neutralizes, and helps prevent re-ignition.',
                'schema_about' => 'Lithium-ion battery fire suppression products', 'page_type' => 'CollectionPage',
            ],
            'banner' => ['image' => $fire('fire-banner-v4.jpg'), 'title' => 'Fire Suppression', 'tagline' => 'FCL-X is the innovative, PFAS-free, water-based lithium-ion battery fire suppressant, engineered to cool, neutralize and help prevent re-ignitions, available as extinguishers, refills and concentrate.', 'tagline_speed' => 40, 'shop_url' => $shop_fclx, 'shop_label' => 'SHOP NOW'],
            'breadcrumb' => ['home' => 'Home', 'current' => 'Fire Suppression'],
            'blocks' => [
                ['layout' => 'intro', 'id' => 'intro', 'paragraphs' => [
                    'A lithium-ion fire does not play by the rules of an ordinary fire. It heats itself from the inside, spreads from cell to cell and can flare up again long after the flames are gone.',
                    'Competitive Choice brings FCL-X, a PFAS-free, water-based suppressant built for exactly that problem, to the facilities, fleets and first responders who cannot afford to guess.',
                ]],
                ['layout' => 'cards', 'id' => 'why', 'tint' => true, 'icons' => true, 'size' => 'lg', 'caps' => true, 'title' => 'Why Lithium Fires Are Different', 'description' => 'Lithium-ion battery fires behave differently from ordinary combustible fires. Heat can propagate from cell to cell, releasing hazardous gases and creating an ongoing risk of re-ignition.', 'items' => [
                    ['title' => 'Thermal Runaway', 'image' => $fire('thermal_icon.png'), 'description' => 'Cell failure can trigger rapidly escalating heat, even without oxygen.'],
                    ['title' => 'Toxic Off-Gases', 'image' => $fire('toxic_icon.png'), 'description' => 'Damaged cells can release hazardous vapors and particulates.'],
                    ['title' => 'Re-Ignition Risk', 'image' => $fire('risk_icon.png'), 'description' => 'Residual heat can cause repeated flare-ups hours or days later.'],
                ]],
                ['layout' => 'steps', 'id' => 'how', 'title' => 'How FCL-X Works', 'items' => [
                    ['title' => 'Penetrates the Battery', 'image' => $fire('penetrates_icon.png'), 'description' => 'Reaches into the cell structure instead of remaining only on the surface.'],
                    ['title' => 'Cools + Neutralizes', 'image' => $fire('cools_icon.png'), 'description' => 'Absorbs heat while helping reduce hazardous off-gases.'],
                    ['title' => 'Prevents Re-Ignition', 'image' => $fire('prevention_icon.png'), 'description' => 'Continues cooling the battery after visible flames are extinguished.'],
                ]],
                ['layout' => 'split', 'id' => 'built', 'tint' => true, 'title' => 'Built for the Fire That Water Alone Can’t Stop.', 'paragraphs' => [
                    'Performance focused on the conditions that make lithium-ion incidents difficult to control.',
                ], 'lines' => ['Deep Cell Penetration', 'Rapidly Cools and Lowers Temperature', 'Reduces Re-ignition and Flashover Risk'], 'image' => $fire('fclx_demo_poster.png'), 'gif' => $fire('fclx_demo.gif'), 'image_alt' => 'FCL-X demonstration'],
                ['layout' => 'cards', 'id' => 'industries', 'icons' => true, 'size' => 'md', 'caps' => true, 'title' => 'Lithium Battery Fire Suppression by Industry', 'items' => [
                    ['title' => 'Manufacturing & Warehousing', 'image' => $fire('manufacture_icon.png')],
                    ['title' => 'Energy Storage System', 'image' => $fire('energy_icon.png')],
                    ['title' => 'EVs & Charging Infrastructure', 'image' => $fire('ev_icon.png')],
                    ['title' => 'Data Centers & Telecom', 'image' => $fire('datacenter_icon.png')],
                    ['title' => 'Micro-mobility & Consumer Electronics', 'image' => $fire('mobility_icon.png')],
                    ['title' => 'Healthcare & Industrial Equipment', 'image' => $fire('healthcare_icon.png')],
                ]],
                ['layout' => 'cards', 'id' => 'products', 'tint' => true, 'size' => 'product', 'caps' => true, 'title' => 'FCL-X Fire Suppressant Solutions', 'description' => 'Products', 'items' => [
                    ['title' => 'FCL-X Extinguishers', 'image' => $fire('fireextinguisher_image.png'), 'description' => 'Ready-to-use lithium-ion fire extinguisher designed for first responders, facilities, and high-risk environments such as EV bays and battery storage areas.', 'url' => 'link:fclx_extinguisher', 'button_label' => 'SHOP NOW'],
                    ['title' => 'Bulk + Recharge', 'image' => $fire('bulkrecharge_image.png'), 'description' => 'FCL-X refill solution for the FCL-X 2.5 Gallon Extinguisher. PFAS-free, water-based agent designed for lithium-ion fire suppression.', 'url' => 'link:fclx_bulk', 'button_label' => 'SHOP NOW'],
                    ['title' => 'Municipal + Industrial', 'image' => $fire('concentrate_image.png'), 'description' => 'A concentrated lithium-ion fire suppression agent engineered for fire departments and large-scale industrial emergencies.', 'url' => 'link:contact', 'internal' => true, 'button_label' => 'REQUEST A QUOTE'],
                ]],
                ['layout' => 'text', 'id' => 'specs', 'title' => 'Need Full Product Specs?', 'paragraphs' => ['Technical data, safety information and documentation for FCL-X are available from the manufacturer.'], 'button_label' => 'VIEW SPECS AT FCL-X.COM', 'button_link' => 'link:fclx_specs'],
                ['layout' => 'faq', 'id' => 'faq', 'title' => 'Fire Suppression FAQs', 'description' => 'Straight answers to the questions facilities, fleets and fire departments ask about lithium-ion fires and FCL-X.', 'items' => [
                    ['question' => 'Why can’t a standard fire extinguisher stop a lithium-ion battery fire?', 'answer' => 'A lithium-ion fire does not depend on outside oxygen the way an ordinary fire does. When a cell fails, it can heat itself from the inside in a chain reaction called thermal runaway, passing heat to neighboring cells. Surface-only agents can knock down visible flames while the cells underneath stay hot, which is why these fires can flare up again. FCL-X is designed to reach into the cell structure and keep cooling, not just coat the surface.'],
                    ['question' => 'What is FCL-X and how does it work?', 'answer' => 'FCL-X is an innovative, PFAS-free, water-based lithium-ion battery fire extinguishing agent engineered to cool, neutralize and help prevent re-ignition. It works in three steps: it penetrates the battery, it cools the cells and helps neutralize hazardous off-gases, and it keeps cooling after visible flames are out so the risk of re-ignition is reduced.'],
                    ['question' => 'What does PFAS-free mean, and why does it matter?', 'answer' => 'PFAS are persistent chemicals used in some traditional firefighting foams, and many organizations are now moving away from them because of environmental, health and regulatory concerns. FCL-X is PFAS-free and water-based, which helps facilities, fire departments and municipalities protect people and property without adding a PFAS burden to their programs.'],
                    ['question' => 'Which FCL-X product is right for my situation?', 'answer' => 'It depends on who is using it and where. The FCL-X 2.5 Gallon Extinguisher is a ready-to-use unit for facilities, first responders and high-risk areas such as EV bays and battery storage rooms. Bulk + Recharge is the refill agent for that extinguisher. Municipal + Industrial is a concentrated agent engineered for fire departments and large-scale industrial emergencies. If you are not sure, tell us about your site and we will point you to the right one.'],
                    ['question' => 'Where should lithium-ion fire suppression be placed?', 'answer' => 'Wherever lithium-ion batteries are stored, charged or used in volume. Common locations include manufacturing and warehouse floors, energy storage systems, EV and fleet charging areas, data centers and telecom rooms, micro-mobility and consumer electronics storage, and healthcare and industrial equipment areas. We can help you think through placement for your layout, and your local fire authority and insurer should be part of the decision.'],
                    ['question' => 'Can I use FCL-X in place of my existing fire protection program?', 'answer' => 'FCL-X is intended to add a layer of protection specifically for lithium-ion battery fires, not to replace your fire code, sprinkler or alarm requirements. Requirements vary by jurisdiction and facility, so confirm how it fits with your authority having jurisdiction, insurer and fire protection engineer. We are glad to supply product information to support that conversation.'],
                    ['question' => 'Can I refill or recharge the extinguisher myself?', 'answer' => 'Bulk + Recharge is the FCL-X refill solution built for the FCL-X 2.5 Gallon Extinguisher, so you can restore a unit to service after use without replacing it. Follow the product instructions and your organization’s safety procedures, and contact our team if you want guidance on refill quantities for a fleet of units.'],
                    ['question' => 'Do you supply fire departments and municipalities?', 'answer' => 'Yes. We supply the Municipal + Industrial concentrate and the FCL-X 2.5 Gallon Extinguisher to fire departments and municipalities. Competitive Choice also holds cooperative and federal contract vehicles, including GSA MAS, TIPS and BuyBoard, so public-sector buyers can ask which vehicle applies to their purchase.'],
                    ['question' => 'How do I order, and how fast can it ship?', 'answer' => 'Order the extinguisher and refills online with the SHOP NOW buttons above, or contact our team for the Municipal + Industrial concentrate, quantity pricing, public-sector purchasing or a site consultation. Availability and delivery timing depend on the product and your location, so we confirm them with your order or quote.'],
                    ['question' => 'Is FCL-X UL-listed or third-party tested?', 'answer' => 'Yes. In independent testing by Kiwa under the NTA 8133 lithium-ion battery standard, FCL-X passed both tests with no re-ignition. The agent also holds a UL Certificate of Compliance for Class A fires, and NC State testing confirmed it is PFAS-free. Sage Labs also tested it independently, and the results show improved capabilities over water and traditional extinguishing agents. LC50 testing confirmed the agent contains no PFAS and is groundwater safe.'],
                    ['question' => 'What fire classes can FCL-X be used on?', 'answer' => 'Our extinguishers are capable of suppressing Class A fires at least 3x faster than water. There is currently no UL rating for any of our extinguishers for Class A, B, C, D or K fires. We are starting a new certification project with UL to seek multi-class ratings, expected to be completed in 2028, based on UL’s process.'],
                    ['question' => 'Is it safe on people, electronics and equipment, and how do I clean up after use?', 'answer' => 'FCL-X contains no PFAS chemicals and is safe for groundwater. It leaves a light residue that the manufacturer describes as non-corrosive and non-conductive. Wear gloves and eye protection, wipe up with water and standard cleaning products, and dispose of waste according to local regulations.'],
                ]],
            ],
            'related' => ['title' => 'More from Competitive Choice', 'links' => [['label' => 'Fire & Safety Supplies', 'link' => '/supplies/fire-safety/'], ['label' => 'Who We Serve', 'link' => 'link:industries'], ['label' => 'Contact Our Team', 'link' => 'link:contact']]],
        ],
    ],

    'who-we-serve' => [
        'title' => 'Who We Serve', 'parent' => '', 'template' => 'who', 'order' => 40,
        'content' => [
            'seo' => [
                'title' => 'Who We Serve | Healthcare, Government, Energy & More | Competitive Choice',
                'description' => 'Competitive Choice serves healthcare, water and wastewater, energy, education, government, state and municipal, commercial, correctional and hospitality customers nationwide.',
                'og_title' => 'Who We Serve | Competitive Choice',
                'og_description' => 'Houston-based. National reach. Industries where infrastructure cannot fail.',
                'schema_about' => 'Industries served by Competitive Choice', 'page_type' => 'CollectionPage',
            ],
            'banner' => ['video' => 'wp-content/themes/competitive-choice/assets/video/whoweserve.mp4', 'image' => 'wp-content/themes/competitive-choice/assets/images/ws-poster.jpg', 'image_alt' => 'A team of healthcare professionals smiling together', 'title' => 'Our Reach<br>and Impact', 'lead' => 'Who benefits from our services'],
            'industries' => ['title' => 'INDUSTRIES WE SERVE', 'description' => 'CCI serves industries where infrastructure cannot fail and operational discipline is non-negotiable. We ship nationally, and our certifications fit federal, state, municipal, and commercial procurement workflows.', 'items' => [
                ['id' => 'healthcare', 'title' => 'HEALTHCARE', 'icon' => 'healthcare', 'w' => 37.33, 'text' => 'Hospitals, clinics, urgent care, long-term care, medical office buildings.'],
                ['id' => 'water-wastewater', 'title' => 'WATER & WASTEWATER', 'icon' => 'water', 'w' => 30, 'text' => 'Municipal water authorities, treatment plants, pumping stations and more.'],
                ['id' => 'energy-utilities', 'title' => 'ENERGY & UTILITIES', 'icon' => 'energy', 'w' => 27, 'text' => 'Power generation, distribution, BESS. FCL-X fire suppression for energy storage.'],
                ['id' => 'education', 'title' => 'EDUCATION', 'icon' => 'education', 'w' => 51.67, 'text' => 'K-12 ISDs, universities, college campuses'],
                ['id' => 'government', 'title' => 'GOVERNMENT', 'icon' => 'government', 'w' => 42, 'text' => 'GSA Schedule, capital, city halls, courthouse, agencies, military, and more'],
                ['id' => 'state-municipal', 'title' => 'STATE & MUNICIPAL', 'icon' => 'state', 'w' => 34.67, 'text' => 'State agencies, city governments, county facilities.'],
                ['id' => 'commercial', 'title' => 'COMMERCIAL', 'icon' => 'commercial', 'w' => 37, 'text' => 'Data centers, office, retail, industrial, and more'],
                ['id' => 'correctional-facilities', 'title' => 'CORRECTIONAL FACILITIES', 'icon' => 'correctional', 'w' => 33.17, 'text' => 'Jails, prisons, transitional centers, detention centers, corrections facilities'],
                ['id' => 'hospitality', 'title' => 'HOSPITALITY', 'icon' => 'hospitality', 'w' => 40.67, 'text' => 'Hotels, motels, and multi-family.'],
            ]],
            'footprint' => ['label' => 'NATIONAL FOOTPRINT', 'title' => 'Houston-based. National reach.', 'text' => 'We ship nationally. Our Houston operations base gives us logistical reach into the Gulf Coast, Texas, and the Southwest, and through our vendor channels (Ferguson, Graybar, and direct manufacturer relationships), we deliver across all 50 states.', 'number' => '50', 'number_label' => 'STATE FOOTPRINT'],
        ],
    ],
];
