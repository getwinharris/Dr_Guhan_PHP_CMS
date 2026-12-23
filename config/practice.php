<?php
// Installation-owned public defaults. Published owner settings take priority.
return [
    'origin'=>'https://drguhanramasamy.com',
    'logo_url'=>'/assets/images/practice/saaga-surgical-centre.png',
    'centre_email'=>'saagasurgicalcentre@gmail.com',
    'phones'=>['+919080484865'],
    'consultation_images'=>[
        'thyroid-consultation'=>'/assets/images/practice/surgery.webp',
        'gallbladder-consultation'=>'/assets/images/practice/digestive-health.webp',
        'proctology'=>'/assets/images/practice/colorectal.webp',
        'hernia-assessment'=>'/assets/images/practice/hernia.webp',
        'general-surgery'=>'/assets/images/editorial/operating-light.webp',
    ],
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
    'palette'=>[
        'palette_primary'=>'#006766','palette_secondary'=>'#217C79','palette_canvas'=>'#F8FBFA',
        'palette_text'=>'#123A40','palette_link'=>'#006766',
    ],
];
