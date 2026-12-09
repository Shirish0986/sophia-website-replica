<?php
// Shared site content. Keep reusable clinic details in one place.
$clinic = [
    'name' => 'Dr. Sophia Chachula, ND',
    'phone' => '(905) 891-3865',
    'phone_link' => '+19058913865',
    'email' => 'Contact form',
    'email_url' => 'https://www.drsophiachachula.com/contact/',
    'address' => '219 Lakeshore Road East, Mississauga, ON, L5G 1G5',
    'booking_url' => 'https://links.scaleup42.com/widget/booking/IBntsIlzjAmiZhNXcwCY',
    'instagram' => 'https://www.instagram.com/dr.sophia.nd/',
    'linkedin' => 'https://www.linkedin.com/',
    'website' => 'https://www.drsophiachachula.com/'
];

// Associative + nested arrays power the navigation dropdowns.
$navigation = [
    ['label' => 'Home', 'url' => '#home'],
    ['label' => 'Clinical Focus', 'url' => '#clinical-focus', 'children' => [
        ['label' => 'Hormones', 'url' => '#conditions'], ['label' => 'Fertility', 'url' => '#conditions'],
        ['label' => 'Pregnancy & Newborn', 'url' => '#clinical-focus'], ['label' => 'Digestion', 'url' => '#clinical-focus'], ['label' => 'Skin', 'url' => '#clinical-focus']
    ]],
    ['label' => 'Services', 'url' => '#services', 'children' => [
        ['label' => 'Nutritional Counselling', 'url' => '#services'], ['label' => 'Acupuncture & Traditional Chinese Medicine', 'url' => '#services'],
        ['label' => 'Botanical Medicine', 'url' => '#services'], ['label' => 'Lifestyle Counselling', 'url' => '#services'], ['label' => 'Laboratory & Clinical Testing', 'url' => '#services']
    ]],
    ['label' => 'About', 'url' => '#about'], ['label' => 'FAQs', 'url' => '#faqs'], ['label' => 'Blog', 'url' => '#blog'], ['label' => 'Contact', 'url' => '#contact']
];

$clinicalFocus = [
    ['title'=>'Hormones & Fertility','description'=>'Balancing hormones and optimizing women’s and men’s health for fertility.','image'=>'assets/images/focus-hormones.jpg','url'=>'#conditions'],
    ['title'=>'Pregnancy & New Born','description'=>'Supporting your pregnancy journey from prenatal to postpartum & newborn care.','image'=>'assets/images/focus-pregnancy.jpg','url'=>'#conditions'],
    ['title'=>'Skin','description'=>'Healing your skin from within. Discovering the root cause of skin conditions.','image'=>'assets/images/focus-skin.jpg','url'=>'#conditions'],
    ['title'=>'Digestion','description'=>'Focusing on finding the root cause and healing digestive concerns.','image'=>'assets/images/focus-digestion.jpg','url'=>'#conditions']
];

$services = [
    ['title'=>'Lifestyle Counselling','description'=>'To optimize your health and wellness, lifestyle counselling focuses on techniques for mindfulness and stress management, improving activity levels and movement, and reducing the effects of environmental health risks.','image'=>'assets/images/service-lifestyle.jpg'],
    ['title'=>'Nutritional Counselling','description'=>'Finding the right foods for you. Nutritional therapies that are individualized and tailored to your personal needs. Nutritional counselling aims to optimize your nutritional status, prevent nutritional deficiencies, and reduce irritating foods that can aggravate conditions.','image'=>'assets/images/blog-plant.jpg'],
    ['title'=>'Acupuncture & Traditional Chinese Medicine','description'=>'Acupuncture is a key practice of Traditional Chinese Medicine that involves stimulating strategic points of the body connected to body systems and diseases. Using a thin needle to penetrate the skin, acupuncture is used to alleviate pain or treat certain conditions.','image'=>'assets/images/acupuncture-traditional-chinese-medicine-img-768x432.jpg'],
    ['title'=>'Botanical Medicine','description'=>'Botanical, or herbal, medicine uses plants and botanical extracts therapeutically to support overall wellbeing and assist in treating acute and chronic diseases. By combining evidence-based research with traditional knowledge, botanical medicine assists in the body’s natural healing process.','image'=>'assets/images/botanical-medicine-img-768x432.jpg'],
    ['title'=>'Laboratory & Clinical Testing','description'=>'Test, don’t guess! Using laboratory testing including blood testing and urinalysis as well as innovative clinical testing such as saliva testing, integrative stool testing, and urine testing to identify hormonal imbalances, SIBO, gut microbiome dysfunctions, and more.','image'=>'assets/images/blog-prenatal.jpg']
];

$conditions = [
 ['title'=>'PCOS Treatment','image'=>'assets/images/condition-pcos.svg','description'=>'PCOS (Polycystic Ovarian Syndrome) is a hormonal disorder in women of reproductive age that is characterized primarily by inconsistent menstruation and excess androgen levels (male hormones). A woman with PCOS may have multiple cysts in her ovaries which are a result of numerous developed follicles that have failed to release an egg. Insulin resistance has a large role in PCOS. Symptoms of PCOS include irregular periods, infertility, excess hair growth, acne, weight gain and an inability to lose weight, increased hair loss and more. Naturopathic doctors can promote healing of PCOS through dietary and lifestyle changes as well as many nutritional supplements that have been researched to support PCOS.'],
 ['title'=>'Infertility Treatments','image'=>'assets/images/condition-fertility.svg','description'=>'Naturopathic doctors focus on healing the body as a whole and treating underlying conditions that would impede the success of pregnancy which include many underlying disorders connected to infertility such as PCOS and endometriosis.'],
 ['title'=>'IVF Treatment','image'=>'assets/images/condition-ivf.svg','description'=>'Naturopathic doctors can be a complement to IVF treatment to assist in increasing your chances of success. Modalities that can be used during IVF include acupuncture, supplemental therapy, dietary counselling and lifestyle counselling to support the body through IVF.'],
 ['title'=>'Hormones Imbalance','image'=>'assets/images/condition-hormones.svg','description'=>'Hormonal imbalances can be a result of a spectrum of diseases and present as many different symptoms, some overlapping. Disorders that can cause hormonal imbalances include thyroid conditions (both hyper and hypothyroidism, PCOS, fibroids, endometriosis, hyperprolactinemia and more). Symptoms may include changes to menstrual cycles, weight gain, hot flashes, increased sweating, changes to sex drive, nervousness and anxiety, and infertility.'],
 ['title'=>'Menopause Treatment','image'=>'assets/images/condition-menopause.svg','description'=>'Both menopause and perimenopause can produce symptoms including mood swings, hot flashes, insomnia, physical discomfort such as vaginal dryness, low libido, and more. Naturopathic doctors can assist women during this time to decrease symptoms, help decrease risk of osteoporosis and improve overall hormone function.'],
 ['title'=>'Gut Disorders','image'=>'assets/images/condition-gut.svg','description'=>'Common gut concerns include chronic bloating, IBS and IBD, constipation and digestive disorders. Gut health is connected to many other bodily functions and systems including hormonal health, mental health, autoimmune diseases and skin. Functional testing can help investigate the root cause of gut symptoms.'],
 ['title'=>'Post Birth Control Syndrome','image'=>'assets/images/condition-birth-control.svg','description'=>'Post-Birth Control Syndrome occurs in the months after stopping birth control and can involve loss of period or irregular cycles, acne and other skin concerns, migraines, mood disorders, hair loss, and more.'],
 ['title'=>'Postpartum Treatment','image'=>'assets/images/condition-postpartum.svg','description'=>'The postpartum period comes with many challenges including post-birth healing, hormonal imbalance, mood disorders, hair loss, nutritional deficiencies and difficulty adjusting. Each individual’s postpartum journey is unique.'],
 ['title'=>'Skin Care and Treatment','image'=>'assets/images/condition-skin.svg','description'=>'Skin conditions including acne, rosacea, eczema, psoriasis, and hyperpigmentation can be connected to underlying conditions. A naturopathic doctor can work with you to determine underlying conditions and provide nutritional, lifestyle, and supplemental guidance.']
];

$faqs = [
 ['question'=>'What is Naturopathic Medicine?','answer'=>'Naturopathic medicine is a distinct health care profession that utilizes traditional medicines with evidence-based science to create natural and holistic solutions to disorders and diseases. It focuses heavily on disease prevention and getting to the root cause of symptoms. Naturopathic doctors (NDs) are trained as primary care providers who manage patients with acute and chronic conditions, while addressing disease and dysfunction at the level of body, mind and spirit. In Ontario, “naturopath”, “ND”, and “naturopathic doctor” are protected titles.'],
 ['question'=>'What are the signs and symptoms of infertility?','answer'=>'Infertility is defined as not being able to get pregnant after 6 months to a year of trying (depending on age). Symptoms of an underlying issue can include abnormal, irregular or painful periods, no periods, skin changes including more acne, changes in sex drive, dark hair growth, hair loss or thinning, unexplained weight gain, hot flashes, painful intercourse and milky breast discharge.'],
 ['question'=>'Does age impact a woman’s fertility?','answer'=>'Yes, age can be a factor in fertility but it isn’t the only factor. A personalized assessment can help explore other factors that may affect fertility.']
];

$blogs = [
 ['title'=>'Can a Plant-Based diet be the Secret to Clear Skin?','date'=>'June 4, 2021','image'=>'assets/images/blog-plant.jpg','url'=>'https://www.drsophiachachula.com/can-a-plant-based-diet-be-the-secret-to-clear-skin/'],
 ['title'=>'The Sugar-Skin Connection','date'=>'May 21, 2021','image'=>'assets/images/blog-sugar.jpg','url'=>'https://www.drsophiachachula.com/sugar-skin-connection/'],
 ['title'=>'What to Look for in a Prenatal Vitamin','date'=>'May 7, 2021','image'=>'assets/images/blog-prenatal.jpg','url'=>'https://www.drsophiachachula.com/choosing-a-prenatal/']
];
