<?php
// Installation-owned public defaults. Published owner settings take priority.
return [
    'origin'=>'https://drguhanramasamy.com',
    'logo_url'=>'/assets/images/practice/saaga-dr-guhan.webp',
    'verify_enquiries'=>true,
    'surgeon'=>[
        'full_name'=>'Dr. Guhan Ramasamy Jeevanandam',
        'qualifications'=>'MBBS, MS (General Surgery), MRCS (Edin), FMAS, FIAGES',
        'experience'=>[
            'Hernia repair'=>'Open, laparoscopic and robotic repair, including hernias in the abdominal wall and at the site of an earlier operation.',
            'Digestive surgery'=>'Appendix and gallbladder removal, upper gastrointestinal endoscopy, diagnostic laparoscopy, and surgery on the stomach and bowel.',
            'Proctology'=>'Treatment of anal and rectal conditions, including complex fistulas, using conventional and minimally invasive techniques such as laser surgery.',
            'Thyroid and breast surgery'=>'Thyroid operations, neck dissection and breast surgery, including mastectomy.',
            'Veins and diabetic foot care'=>'Treatment of varicose veins and surgical care for diabetic foot wounds, including removal of damaged tissue.',
            'Emergency and minor surgery'=>'Trauma surgery, emergency abdominal operations and minor procedures under local anaesthesia.',
        ],
        'training'=>[
            ['2025', 'Minimally invasive proctology', 'Master in Minimally Invasive Proctology at IMMAST in Mumbai, under Dr. Kushal Mittal.'],
            ['2023', 'Critical care and healthcare management', 'Advanced Trauma Life Support at TACT Academy, Chennai, and Care of the Critically Ill Surgical Patient at Symbiosis, Pune. Postgraduate diploma in healthcare management from Loyola Institute of Business Management, Chennai.'],
            ['2021', 'Gastrointestinal and endoscopic surgery', 'Fellowship of the Indian Association of Gastrointestinal and Endoscopic Surgeons (FIAGES).'],
            ['2019', 'Surgical membership and fellowship', 'Membership of the Royal College of Surgeons of Edinburgh and Fellowship in Minimal Access Surgery through the Association of Minimal Access Surgeons of India.'],
            ['2016', 'MS in General Surgery', 'PSG Institute of Medical Sciences and Research, Coimbatore. His dissertation examined common causes of small bowel obstruction.'],
            ['2012', 'MBBS and internship', 'PSG Institute of Medical Sciences and Research, Coimbatore.'],
        ],
        'publications'=>[
            ['2024','Valproate-induced pancreatitis','International Medicine','https://www.theinternationalmedicine.org/index.php/tim/article/view/61'],
            ['2024','A fungal mass in the neck and chest','International Medicine','https://www.theinternationalmedicine.org/index.php/tim/article/view/65'],
            ['2024','Ectopic thyroid tissue and multinodular goitre','International Medicine','https://www.theinternationalmedicine.org/index.php/tim/article/view/66'],
            ['2023','Comparing two keyhole techniques for inguinal hernia repair','International Journal of Academic Medicine and Pharmacy','https://academicmed.org/Uploads/Volume5Issue5/250.%20%5B1667.%20JAMP_Muthuraman%20Muthukaruppan%5D%201264-1269.pdf'],
            ['2023','Wound healing after open abdominal surgery','International Journal of Academic Medicine and Pharmacy','https://academicmed.org/Uploads/Volume5Issue5/249.%20%5B1614.%20JAMP_Muthuraman%20Muthukaruppan%5D%201259-1263.pdf'],
            ['2022','Leg blood flow in people with diabetes, with and without foot ulcers','Journal of Cardiovascular Disease Research','https://jcdronline.org/index.php/JCDR/article/view/8254'],
            ['2019','Vacuum-assisted closure and conventional dressings for diabetic wounds','New Indian Journal of Surgery','https://rfppl.co.in/article/vacuum-assisted-closure-versus-conventional-wound-therapy-in-the-management-of-diabetic-wounds/16948'],
        ],
    ],
    'centre_email'=>'saagasurgicalcentre@gmail.com',
    'phones'=>['+919080484865'],
    'consultation_images'=>[
        'thyroid-consultation'=>'/assets/images/practice/surgery.webp',
        'gallbladder-consultation'=>'/assets/images/practice/digestive-health.webp',
        'proctology'=>'/assets/images/practice/colorectal.webp',
        'hernia-assessment'=>'/assets/images/practice/hernia.webp',
        'general-surgery'=>'/assets/images/editorial/operating-light.webp',
    ],
    // Lead with these published guides, followed by the remaining library in publication order.
    'home_guides'=>['hernia-repair','laparoscopic-surgery','thyroid-nodules','gallstones','appendicitis','piles-and-fissures'],
    // The menu uses short labels. Only public posts resolve to links.
    'guide_menus'=>[
        'colorectal'=>[
            'colorectal-surgery'=>'Colorectal surgery', 'piles'=>'Piles', 'anal-fissure'=>'Anal fissure',
            'anal-fistula'=>'Anal fistula', 'pilonidal-sinus'=>'Pilonidal sinus', 'rectal-prolapse'=>'Rectal prolapse',
            'constipation'=>'Constipation', 'bowel-control'=>'Bowel incontinence',
            'pelvic-floor-dyssynergia'=>'Pelvic floor dyssynergia', 'bowel-polyps'=>'Bowel polyps',
            'anal-warts'=>'Anal warts', 'inflammatory-bowel-disease'=>'Inflammatory bowel disease',
            'familial-adenomatous-polyposis'=>'Familial polyposis',
        ],
        'laparoscopy'=>[
            'laparoscopic-surgery'=>'Keyhole surgery', 'robotic-surgery'=>'Robotic surgery',
            'appendectomy'=>'Appendix removal', 'gallstones'=>'Gallstones', 'gallbladder-removal'=>'Gallbladder removal',
            'reflux-surgery'=>'Reflux surgery', 'hpb-surgery'=>'Liver and pancreatic surgery',
            'bariatric-surgery'=>'Weight loss surgery', 'gastrointestinal-cancer-surgery'=>'Digestive cancer surgery',
            'achalasia'=>'Achalasia', 'difficulty-swallowing'=>'Difficulty swallowing',
        ],
        'hernia'=>[
            'hernia-repair'=>'When to consider repair', 'keyhole-hernia-repair'=>'Keyhole hernia repair',
            'umbilical-hernia'=>'Umbilical hernia', 'inguinal-hernia'=>'Inguinal hernia', 'femoral-hernia'=>'Femoral hernia',
            'recurrent-hernia'=>'Recurrent hernia', 'hiatus-hernia'=>'Hiatus hernia', 'incisional-hernia'=>'Incisional hernia',
            'ventral-hernia'=>'Ventral hernia', 'abdominal-wall-reconstruction'=>'Abdominal wall reconstruction',
        ],
        'cases'=>[
            'case-appendicitis'=>'Suspected appendicitis', 'case-pancreatitis'=>'Chronic pancreatitis',
            'case-gallstones'=>'Multiple gallstones', 'case-cholecystectomy'=>'Gallbladder surgery',
            'case-lift'=>'Fistula surgery with LIFT', 'case-diverticulitis'=>'Recurring diverticulitis',
            'case-rectopexy'=>'Laparoscopic rectopexy', 'case-pregnancy'=>'Surgery during pregnancy',
        ],
        'help'=>[
            'patient-questions'=>'Frequently asked questions', 'your-surgical-consultation'=>'Preparing for a visit',
            'surgical-atlas'=>'Illustration gallery', 'how-to-use-support'=>'Using website support',
        ],
    ],
    'profile'=>[
        'public_email'=>'drguhanramasamy@gmail.com',
        'address'=>'Saaga Surgical Centre, Coimbatore, Tamil Nadu',
        'locality'=>'Coimbatore', 'region'=>'Tamil Nadu',
        'facebook_url'=>'https://www.facebook.com/saagasurgicalcentre',
        'instagram_url'=>'https://www.instagram.com/saagasurgicalcentre',
        'youtube_url'=>'https://www.youtube.com/@saagasurgicalcentre',
        'name'=>'Dr. Guhan Ramasamy', 'short_name'=>'Dr. Guhan', 'admin_name'=>'Dr. Guhan Ramasamy',
        'tagline'=>'General & laparoscopic surgeon in Coimbatore',
        'description'=>'Dr. Guhan Ramasamy is a general and laparoscopic surgeon who writes about digestive health, hernia repair and surgical care.',
        'footer_description'=>'General and gastrointestinal surgery. For urgent symptoms, seek emergency care at your nearest hospital.',
        'organization_type'=>'ProfessionalService', 'country'=>'IN',
    ],
    'editorial'=>['pine'=>'#103B37', 'paper'=>'#FAF8F1', 'clay'=>'#A84D30'],
    'palette'=>[
        'palette_primary'=>'#006766','palette_secondary'=>'#217C79','palette_canvas'=>'#F8FBFA',
        'palette_text'=>'#123A40','palette_link'=>'#006766',
    ],
];
