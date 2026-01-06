<?php 

$pages =[

    'endoscopy' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Endoscopy',
        'video' => "https://www.youtube.com/embed/T51ndKh8-Jk?si=lFkWpDEpVItlT2tq", // no video provided
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Endoscopy",
                'para' => [
                    "A cut on your skin can be seen by the naked eye, but injuries and infections to internal organs are not so easily visible to the eye.",
                    "The procedure to view and operate on the body’s internal organs is known as an endoscopy.",
                    "An endoscopy is performed using a flexible tube with a camera attached at one end known as an endoscope. This is inserted into the body through a natural opening such as the mouth or through a small incision."
                ],
                'list' => []
            ],
    
            // Section 1: Procedure
            [
                'heading' => "How Endoscopy Works",
                'para' => [
                    "While the camera gives the doctor a view of the internal organs, forceps or scissors can be used to operate or remove tissue for biopsy.",
                    "Since an endoscopy is performed without making large incisions, it reduces the risk of scarring."
                ],
                'list' => []
            ],
    
            // Section 2: Types of Endoscopy
            [
                'heading' => "Types of Endoscopies",
                'para' => [
                    "Endoscopies can be used for both diagnostic and therapeutic purposes.",
                    "It is also one of the key means for early detection of cancer.",
                    "There are 3 main types of endoscopies:"
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Colonoscopy – A scope is inserted through the anus to view the colon.",
                            "Upper Gastrointestinal Endoscopy – A scope is inserted through the mouth to examine the esophagus and upper intestinal tract.",
                            "Enteroscopy – A scope is inserted through the mouth or anus to view the small intestines."
                        ]
                    ]
                ]
            ]
        ]
    ],
    'colonoscopy' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Colonoscopy',
        'video' => "", // No video provided
        'img' =>"Colonoscopy.jpg",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Colonoscopy",
                'para' => [
                    "Colonoscopy is a medical procedure that examines the colon — also known as the large bowel or large intestine.
                    This procedure can be used to look for diseases of the colon and to help diagnose symptoms such as unexplained diarrhoea or abdominal pain."
                ],
                'list' => []
            ],
    
            // Section 1: The Procedure
            [
                'heading' => "How Colonoscopy is Performed",
                'para' => [
                    "During the colonoscopy, you will lie on your left side with your knees tucked up to your chest.
                    Your anaesthetist will insert an intravenous line into the back of your hand to provide medication that will put you to sleep during the procedure.
                    The anaesthetist and a nurse will monitor your vital signs and look after you during the procedure.
                    The gastroenterologist will then insert a colonoscope — a long, thin, flexible tube with a tiny fibre-optic video camera and light at the end — into your rectum and up into your colon.
                    After the colonoscope reaches the far end of the colon, as it is slowly withdrawn, your doctor will carefully examine the colon lining."
                ],
                'list' => []
            ],
    
            // Section 2: Benefits and Risks
            [
                'heading' => "Benefits and Risks",
                'para' => [
                    "Colonoscopy often provides the means for accurate diagnosis and treatment of colon abnormalities without the need for major surgery.",
                    "Bleeding and puncture of the colon are possible but uncommon complications."
                ],
                'list' => []
            ],
    
            // Section 3: Recovery
            [
                'heading' => "Recovery After Colonoscopy",
                'para' => [
                    "A colonoscopy usually takes 30 to 60 minutes.
                    You may have mild cramping or the sensation of gas after the procedure, although this usually passes within an hour.
                    You will need to stay at the colonoscopy facility for one to two hours in order for the sedative to wear off, and then have someone else drive you home.",
                    
                    "Rarely, some people experience severe abdominal pain, fever, bloody bowel movements, dizziness, or weakness afterward.
                    If you experience any of these side effects, contact your doctor immediately.
                    It is important to read your discharge instructions carefully; for instance, medications such as blood thinners may need to be stopped temporarily.
                    Normally, you will be fully recovered by the next day and may return to your regular activities."
                ],
                'list' => []
            ],
        ]
    ],

    'sigmoidoscopy' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Sigmoidoscopy',
        'video' => "", // No video provided
        'img'=>"sigmo.jpg",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Sigmoidoscopy",
                'para' => [
                    "Sigmoidoscopy is a diagnostic procedure used in gastroenterology.",
                    "It is a medical examination of the sigmoid colon with a flexible tube inserted through the anus.",
                    "A sigmoidoscopy is also called flexible sigmoidoscopy and is often used as a general screening tool for colon cancer."
                ],
                'list' => []
            ],
    
            // Section 1: Sigmoidoscopy vs Colonoscopy
            [
                'heading' => "Difference Between Sigmoidoscopy and Colonoscopy",
                'para' => [
                    "Both colonoscopy and sigmoidoscopy use a thin, flexible tube with a camera at the end to examine the colon.",
                    "The difference lies in the portion of the colon examined:",
                ],
                'list' => [
                    [
                    'hasList' => 'points',
                    'list_heading'=>'',
                    'list_item'=>[
                    "Colonoscopy examines the entire colon.",
                    "Sigmoidoscopy only views the left side of the colon.",
                    "Sigmoidoscopy is easier, does not usually require sedation, but may miss findings that colonoscopy can detect.",
                    ]
                    ]
                ]
            ],
    
            // Section 2: Flexible Sigmoidoscopy
            [
                'heading' => "What is Flexible Sigmoidoscopy?",
                'para' => [
                    "Flexible sigmoidoscopy is a procedure in which a gastroenterologist examines the rectum and lower (sigmoid) colon.",
                    "The instrument is a flexible tube approximately 60 cm long with minimal thickness.",
                    "During the procedure, tissue samples can be taken to diagnose ulcers, abnormal cells, polyps, or cancer."
                ],
                'list' => []
            ],
    
            // Section 3: The Procedure
            [
                'heading' => "Sigmoidoscopy Procedure",
                'para' => [
                    "Patients with altered bowel habits, rectal bleeding, abdominal pain, or unexplained weight loss may be advised a sigmoidoscopy.",
                    "An enema or laxative is usually given a few hours before the procedure to empty the bowels.",
                    "You will lie on your left side on an examination table, and a thin flexible tube called a sigmoidoscope will be inserted into the anus.",
                    "The sigmoidoscope has a light and a very small camera that transmits images to a monitor for detailed examination.",
                    "Air may be introduced to inflate the colon for easier examination.",
                    "The procedure usually does not require anaesthesia."
                ],
                'list' => []
            ],
    
            // Section 4: Safety & Recovery
            [
                'heading' => "Safety and Recovery",
                'para' => [
                    "The procedure is not painful, though it may feel uncomfortable.",
                    "It generally takes a few minutes and rarely causes complications.",
                    "Slight bleeding may occur if tissue samples are taken.",
                    "Polyps and abnormal growths can also be removed during the procedure."
                ],
                'list' => []
            ]
        ]
    ],
    'poem' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'POEM (Peroral Endoscopic Myotomy)',
        'video' => "", // No video provided
        'img' => "poem.jpeg",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is POEM?",
                'para' => [
                    "POEM (Peroral Endoscopic Myotomy) is a procedure used to treat esophagus muscle disorders that cause swallowing difficulties.",
                    "An endoscope is passed through the patient’s mouth to examine and treat the esophagus muscles.",
                    "Unlike open surgery, POEM does not involve external cuts on the chest, which greatly reduces complications.",
                    "The procedure is done under anesthesia, and patients are advised to follow a prescribed diet before treatment."
                ],
                'list' => []
            ],
    
            // Section 1: Procedure
            [
                'heading' => "How is POEM Performed?",
                'para' => [
                    "After necessary tests and antibiotics, the doctors begin the treatment.",
                    "A knife attached to the endoscope loosens the tight muscles of the esophagus.",
                    "This ensures smooth functioning of the muscles and allows proper swallowing of food.",
                    "Once the procedure is completed, the endoscope is removed and the patient is observed for a day.",
                    "Patients are usually discharged the next day once the doctors confirm that the esophagus muscles are functioning normally.",
                    "When performed by an expert team, POEM is considered a safe and effective procedure."
                ],
                'list' => []
            ],
    
            // Section 2: Symptoms
            [
                'heading' => "Symptoms Treated by POEM",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Difficulty swallowing (dysphagia)",
                            "Regurgitation of food or liquids",
                            "Chest pain or discomfort",
                            "Unintentional weight loss",
                            "Heartburn or acid reflux",
                            "Feeling of food stuck in the chest"
                        ]
                    ]
                ]
            ],
    
            // Section 3: Benefits
            [
                'heading' => "Benefits of POEM",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Minimally invasive, no external incisions",
                            "Shorter hospital stay and faster recovery",
                            "Effective long-term relief from swallowing difficulties",
                            "Lower risk of complications compared to open surgery",
                            "Improved quality of life"
                        ]
                    ]
                ]
            ]
        ]
    ],
    

    'esd' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'ESD (Endoscopic Submucosal Dissection)',
        'video' => "", // No video provided
        'img' => 'esd.jpg',
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is ESD?",
                'para' => [
                    "ESD (Endoscopic Submucosal Dissection) is a procedure used to eliminate cancer from the gastrointestinal tract without removing the actual organ.",
                    "This minimally invasive approach helps reduce complications compared to traditional surgery.",
                    "ESD is often combined with surgery and additional therapies as part of cancer treatment.",
                    "Gastric cancer develops due to uncontrolled cell division in the esophagus or stomach, and ESD provides a targeted treatment option."
                ],
                'list' => []
            ],
    
            // Section 1: Procedure
            [
                'heading' => "How is ESD Performed?",
                'para' => [
                    "An endoscope is inserted through the patient’s mouth after anesthesia is given.",
                    "The tumor’s location is identified and carefully cut out using specialized sharp tools via the mouth.",
                    "The entire cancerous tumor is removed in one piece without harming nearby organs.",
                    "After treatment, the chances of cancer recurrence are very low — less than 5%.",
                    "Patients usually recover within a week and can return to their normal routine once they feel fit and healthy."
                ],
                'list' => []
            ],
    
            // Section 2: Benefits
            [
                'heading' => "Benefits of ESD",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Minimally invasive cancer treatment",
                            "Preserves the affected organ",
                            "Removes the tumor in one piece for accuracy",
                            "Low recurrence risk (less than 5%)",
                            "High success rate",
                            "Faster recovery compared to open surgery"
                        ]
                    ]
                ]
            ]
        ]
    ],
    

    'eus' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Endoscopic Ultrasound (EUS)',
        'video' => "", // No video link provided
        'img' => 'ult.jpg',
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is Endoscopic Ultrasound (EUS)?",
                'para' => [
                    "Endoscopic Ultrasound (EUS) is a minimally invasive procedure used to assess digestive (gastro and pancreatobiliary) and lung diseases.",
                    "It produces detailed images of the lining and walls of the digestive tract, chest, and nearby organs such as the pancreas, liver, bile ducts, and lymph nodes.",
                    "EUS has evolved from being purely diagnostic to also enabling invasive diagnostics and therapeutic procedures.",
                    "It is considered the best imaging technique to diagnose pancreatic tumors, cysts, stones, and lymph nodes, and can also be used as a therapeutic tool for cancer-related pain."
                ],
                'list' => []
            ],
    
            // Section 1: How it Works
            [
                'heading' => "How does EUS Work?",
                'para' => [
                    "During the procedure, high-frequency sound waves are used to create detailed black-and-white images of internal organs and tissues.",
                    "The endoscope allows doctors to view structures that cannot be clearly seen on a CT scan or MRCP.",
                    "EUS is often combined with a fine-needle aspiration (FNAS) to collect fluid or tissue samples for biopsy.",
                    "The procedure typically takes 20 to 45 minutes and involves minimal instruments, making it less invasive than surgery."
                ],
                'list' => []
            ],
    
            // Section 2: Advantages
            [
                'heading' => "Advantages of EUS",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Provides highly detailed imaging of the pancreas and nearby organs",
                            "More accurate than CT scans or MRCP in certain cases",
                            "Avoids radiation exposure from CT scans",
                            "Safe for patients with kidney issues or CT scan allergies",
                            "Enables both diagnostic and therapeutic procedures"
                        ]
                    ]
                ]
            ],
    
            // Section 3: When is EUS Recommended?
            [
                'heading' => "When does a doctor recommend EUS?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "To identify cancers of the esophagus, stomach, pancreas, and rectum",
                            "To diagnose chronic pancreatitis, pancreatic cancer, and cysts",
                            "To detect abnormalities in the bile duct, such as stones in the bile duct or gallbladder",
                            "To evaluate lumps or bumps in the intestinal wall hidden under normal lining",
                            "To detect lung cancer",
                            "To study the rectum and anal canal in cases of fecal incontinence"
                        ]
                    ]
                ]
            ]
        ]
    ],
    

    'liver' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Liver Biopsy',
        'video' => "", // No video link provided
        'img' => "liver.webp",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is a Liver Biopsy?",
                'para' => [
                    "A liver biopsy is a medical procedure in which a small piece of liver tissue is extracted and examined under a microscope.",
                    "It is primarily used to diagnose liver disease, assess the extent of liver damage, and determine disease severity.",
                    "Doctors recommend this procedure when other test results suggest liver issues but do not provide enough detail.",
                    "It is also performed after liver transplantation to monitor the condition of the liver."
                ],
                'list' => []
            ],
    
            // Section 1: Uses
            [
                'heading' => "Why is a Liver Biopsy Done?",
                'para' => [
                    "A liver biopsy helps in the diagnosis and staging of several liver conditions and assists doctors in planning appropriate treatment.",
                    "It can also monitor the effects of ongoing treatments for liver-related diseases."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Chronic Hepatitis B or C",
                            "Alcoholic liver disease",
                            "Wilson’s disease",
                            "Biliary cirrhosis",
                            "Assessment post-liver transplant"
                        ]
                    ]
                ]
            ],
    
            // Section 2: Types
            [
                'heading' => "Types of Liver Biopsy",
                'para' => [
                    "The choice of biopsy depends on the patient’s medical condition and overall health."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Percutaneous liver biopsy",
                            "Transjugular biopsy",
                            "Laparoscopic biopsy"
                        ]
                    ]
                ]
            ],
    
            // Section 3: Preparation
            [
                'heading' => "Preparation for Liver Biopsy",
                'para' => [
                    "Your healthcare provider will give specific instructions to prepare for the procedure.",
                    "Following these guidelines carefully helps ensure a safe and accurate test."
                ],
                'list' => []
            ],
    
            // Section 4: Risks
            [
                'heading' => "Risks of Liver Biopsy",
                'para' => [
                    "Liver biopsy is generally safe, but as with any medical procedure, some temporary risks may occur."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Pain at the biopsy site",
                            "Bleeding",
                            "Infection"
                        ]
                    ]
                ]
            ],
    
            // Section 5: Consultation
            [
                'heading' => "Consultation",
                'para' => [
                    "Consult Dr. Shivam Khare for a comprehensive liver biopsy panel to ensure early detection, accurate diagnosis, and effective treatment of liver conditions."
                ],
                'list' => []
            ]
        ]
    ],
    
    'ercp' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'ERCP (Endoscopic Retrograde Cholangiopancreatography)',
        'video' => "https://youtu.be/51htuNT-tl8",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is ERCP?",
                'para' => [
                    "ERCP (Endoscopic Retrograde Cholangiopancreatography) is a diagnostic and therapeutic technique that combines upper gastrointestinal endoscopy and X-rays.",
                    "It is used to treat conditions related to the bile ducts and pancreatic ducts."
                ],
                'list' => []
            ],
    
            // Section 1: About the ducts
            [
                'heading' => "What are the Bile and Pancreatic Ducts?",
                'para' => [
                    "Bile ducts are tubes that carry bile from the liver to the gall bladder and duodenum.",
                    "Pancreatic ducts are tubes that carry pancreatic juices from the pancreas to the duodenum."
                ],
                'list' => []
            ],
    
            // Section 2: Why ERCP is performed
            [
                'heading' => "Why do Doctors Perform ERCP?",
                'para' => [
                    "Doctors perform ERCP to examine and treat blockages or narrowing of bile and/or pancreatic ducts. These blockages can occur due to various reasons."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Gallstones",
                            "Pancreatic pseudocysts",
                            "Trauma",
                            "Surgical complications of bile or pancreatic ducts",
                            "Acute pancreatitis",
                            "Chronic pancreatitis",
                            "Tumor of the bile duct",
                            "Tumor of the pancreas"
                        ]
                    ]
                ]
            ],
    
            // Section 3: Preparation
            [
                'heading' => "Getting Ready for ERCP",
                'para' => [
                    "ERCP is performed under general anesthesia or sedation.",
                    "You must share your medical history and current medications with your doctor. Some medicines may need to be stopped temporarily.",
                    "You will need to fast (no food or drink) for a specified period before the procedure, as advised by your doctor."
                ],
                'list' => []
            ],
    
            // Section 4: Procedure
            [
                'heading' => "Procedure of ERCP",
                'para' => [
                    "The procedure is carried out under sedation to relax the patient and prevent gagging.",
                    "An endoscope is inserted through the mouth, passing through the esophagus and stomach, and into the duodenum.",
                    "The doctor identifies the opening of the bile and pancreatic ducts.",
                    "A catheter is inserted into the ducts, and a contrast dye is injected to make them visible on X-rays (fluoroscopy).",
                    "This helps the doctor detect any blockages or narrowing in the ducts."
                ],
                'list' => []
            ],
    
            // Section 5: CBD Stenting
            [
                'heading' => "What is CBD Stenting?",
                'para' => [
                    "During ERCP, the doctor may insert a stent into the bile duct to open up narrowed passages.",
                    "The stent helps in restoring normal bile drainage."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Stent is placed using a small wire.",
                            "Wire is removed after the stent is in place.",
                            "Risks may include allergic reactions or breathing problems."
                        ]
                    ]
                ]
            ],
    
            // Section 6: PD Stenting
            [
                'heading' => "What is PD Stenting?",
                'para' => [
                    "Pancreatic duct (PD) stenting is used to lower the risk of post-ERCP pancreatitis in high-risk patients.",
                    "It is also useful in treating conditions like pancreas divisum, pancreatitis, and pancreatic fistulae."
                ],
                'list' => []
            ],
    
            // Section 7: Complications
            [
                'heading' => "Complications Related to ERCP",
                'para' => [
                    "ERCP is generally safe but, like any procedure, it carries some risks.",
                    "The most common complication is pancreatitis, which causes abdominal pain."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Vomiting",
                            "Chills",
                            "Fever",
                            "Abdominal pain",
                            "Blood in stool"
                        ]
                    ]
                ]
            ],
    
            // Section 8: Conclusion
            [
                'heading' => "Conclusion",
                'para' => [
                    "ERCP is less invasive than surgery and has a high success rate.",
                    "Doctors may recommend ERCP if you have jaundice, stones in the bile or pancreatic ducts, or other duct-related problems to determine if surgery is required."
                ],
                'list' => []
            ]
        ]
    ],
    
    '24' => [
        'banner-image' => 'images/hero-banner.jpg',
        'img' => 'hours.jpg',
        'header' => '24 Hour PH Manometry And Impedance',
        'video' => "",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is 24-hour pH Impedance Testing?",
                'para' => [
                    "24-hour pH impedance testing is a method used to evaluate acid and non-acid reflux from the stomach into the esophagus (the passage between mouth and stomach) over a full day.",
                    "It is an outpatient procedure that measures the pH (acid level) and the occurrence of reflux episodes, combined with esophageal manometry."
                ],
                'list' => []
            ],
    
            // Section 1: Why it's done
            [
                'heading' => "Why is 24-hour pH Study Done?",
                'para' => [
                    "Symptoms of GERD or reflux can be confusing, as many other gastrointestinal conditions can mimic them.",
                    "This study is performed if medications do not relieve symptoms, if long-term medicines are required, or if surgery is being considered."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "To confirm the diagnosis of GERD (Gastroesophageal Reflux Disease).",
                            "To identify causes of persistent symptoms like heartburn and regurgitation.",
                            "To evaluate patients being considered for anti-reflux surgery.",
                            "To assess uncommon symptoms like chest pain, chronic cough, asthma, or throat discomfort.",
                            "To measure effectiveness of current GERD treatment."
                        ]
                    ]
                ]
            ],
    
            // Section 2: Esophageal pH Test
            [
                'heading' => "How is the Esophageal pH Test Performed?",
                'para' => [
                    "A thin, flexible tube with a sensor at the tip is passed through the nose, down the esophagus, and positioned just above the lower esophageal sphincter (LES).",
                    "Esophageal manometry is performed first to locate the LES accurately.",
                    "The sensor records acid exposure, reflux events, and correlation with symptoms over 24 hours.",
                    "The probe is connected to a small recording device worn on a belt or shoulder strap."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Patient presses a button on the recorder when symptoms occur.",
                            "Meals and lying-down times are logged.",
                            "Instructions are provided by the technician for proper handling.",
                            "Device must be kept dry and batteries should not be removed during the study."
                        ]
                    ]
                ]
            ],
    
            // Section 3: Benefits
            [
                'heading' => "Benefits of the 24-hour pH Manometry and Impedance Test",
                'para' => [
                    "This test provides an objective confirmation of reflux episodes and their relation to symptoms.",
                    "If symptoms are not due to reflux, manometry can help detect other esophageal motility disorders."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Helps guide long-term treatment decisions.",
                            "Determines if surgery is a better option than prolonged medication.",
                            "Improves accuracy of GERD diagnosis.",
                            "Detects esophageal motility disorders such as achalasia or dyssynergia."
                        ]
                    ]
                ]
            ]
        ]
    ],
            
    'capsule' => [
        'banner-image' => '',
        'img' => 'capsule.jpg',
        'header' => 'Capsule Endoscopy',
        'video' => "",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is Capsule Endoscopy?",
                'para' => [
                    "Unlike traditional endoscopy which uses a long, flexible tube, capsule endoscopy uses a tiny wireless camera inside a capsule. Once swallowed, the capsule captures images of the digestive tract as it moves through.",
                    "It is especially useful for imaging the small intestine, an area that is difficult to reach using other methods."
                ],
                'list' => []
            ],
    
            // Section 1: How it Works
            [
                'heading' => "How Does Capsule Endoscopy Work?",
                'para' => [
                    "The capsule contains a miniature camera that takes thousands of pictures as it travels through the digestive system.",
                    "Patients are required to wear a special belt or recorder on the waist, which receives the images wirelessly from the capsule.",
                    "Before the test, patients must avoid eating or drinking for 24 hours to ensure clear images."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "The capsule is swallowed with water.",
                            "It transmits thousands of images wirelessly to a recorder.",
                            "After about 9 hours, the capsule passes naturally in the stool.",
                            "Images are later reviewed by the doctor for diagnosis."
                        ]
                    ]
                ]
            ],
    
            // Section 2: Benefits
            [
                'heading' => "Benefits of Capsule Endoscopy",
                'para' => [
                    "Capsule endoscopy is one of the safest and least invasive diagnostic procedures.",
                    "It allows doctors to clearly visualize areas of the digestive tract that cannot be reached by traditional endoscopy."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Provides detailed images of the small intestine.",
                            "Minimal risks compared to conventional endoscopy.",
                            "Non-invasive and painless procedure.",
                            "Helps detect conditions like bleeding, Crohn’s disease, and tumors."
                        ]
                    ]
                ]
            ],
    
            // Section 3: Safety & Care
            [
                'heading' => "Safety and Aftercare",
                'para' => [
                    "The procedure is safe with minimal side effects. The capsule usually passes naturally within a day.",
                    "Patients can resume normal activities soon after swallowing the capsule.",
                    "Doctors carefully monitor the results and provide further treatment if required."
                ],
                'list' => []
            ]
        ]
    ],
    
    'fibroscan' => [
        'banner-image' => '',
        'img' => 'fib.jpg',
        'header' => 'Fibroscan (Liver Elastography)',
        'video' => "",
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "What is Fibroscan?",
                'para' => [
                    "Fibroscan, also known as liver elastography, is a specialized imaging test that evaluates the liver for fibrosis.",
                    "Fibrosis occurs when scar tissue builds up in the liver, reducing blood flow and impairing function. If left untreated, it can progress to severe liver disease."
                ],
                'list' => []
            ],
    
            // Section 1: Risks
            [
                'heading' => "Are There Any Risks?",
                'para' => [
                    "Fibroscan is a safe, non-invasive procedure with no significant risks.",
                    "The only potential concern is a diagnostic error, which is very rare."
                ],
                'list' => []
            ],
    
            // Section 2: Preparation
            [
                'heading' => "How to Prepare for Fibroscan",
                'para' => [
                    "Minimal preparation is required for this test.",
                    "Patients are advised not to eat or drink anything for at least 4 hours before the procedure."
                ],
                'list' => []
            ],
    
            // Section 3: The Test
            [
                'heading' => "How is the Test Performed?",
                'para' => [
                    "The Fibroscan procedure takes about 15 minutes and is completely painless.",
                    "During the test, a small amount of gel is applied to the skin between the ribs on the right side.",
                    "A probe is gently moved across the area to assess liver stiffness and detect fibrosis."
                ],
                'list' => []
            ]
        ]
    ],
    
    'hvpg' => [
        'banner-image' => 'images/hero-banner.jpg',
        'img' => 'images/hsv.png',
        'header' => 'Hepatic Hemodynamic (HVPG)',
        'video' => "",
        'content' => [
    
            // Section 0: Intro
            [
                'heading' => "Hepatic Hemodynamic (HVPG)",
                'para' => [
                    "Hepatic venous pressure gradient (HVPG) measurement is considered the gold standard for evaluating portal hypertension.",
                    "Normal portal pressure ranges between 5–10 mmHg. Once portal pressure rises to 12 mmHg or greater, complications such as varices and ascites may occur.",
                    "Cirrhosis is the most common cause of portal hypertension, though other liver diseases may also lead to increased pressure."
                ],
                'list' => []
            ],
    
            // Section 1: Portal Vein Overview
            [
                'heading' => "Understanding the Portal Vein",
                'para' => [
                    "The portal vein carries blood from the intestines, stomach, spleen, pancreas, and gallbladder to the liver.",
                    "It divides into two lobar veins:"
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "The right branch drains the cystic vein.",
                            "The left branch connects with the umbilical and paraumbilical veins."
                        ]
                    ]
                ]
            ],
    
            // Section 2: Measurement
            [
                'heading' => "How is HVPG Measured?",
                'para' => [
                    "Direct portal pressure measurement is rarely performed due to its invasiveness, complications, and the effect of anesthesia.",
                    "Instead, HVPG is used as an indirect but reliable method to approximate portal venous pressure."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => "The procedure involves:",
                        'list_item' => [
                            "A balloon catheter is inserted via the femoral or internal jugular vein.",
                            "It is advanced under fluoroscopy into a hepatic vein branch.",
                            "Free hepatic venous pressure (FHVP) is recorded without obstruction.",
                            "Wedged hepatic venous pressure (WHVP) is recorded after inflating the balloon to block the vein.",
                            "HVPG is calculated as WHVP minus FHVP, which reflects the portal venous pressure."
                        ]
                    ]
                ]
            ]
        ]
    ],
    
    
]
?>