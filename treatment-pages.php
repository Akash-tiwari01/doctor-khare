<?php 

$pages= [
    
    'alcholic'=>[ 
        'banner-image'=>'images/hero-banner-2.jpg',
        'header'=>'Alcoholic Liver Disease',
        'content'=> [ 

            [
                'heading'=> "Alcoholic Liver Disease",
                'hasList'=>'nill',
                'para'=>[
                    'The liver is the second biggest organ in the human body and works through the day and night removing toxins, fighting infections, aiding digestion and lowering cholesterol levels. The over-consumption of alcohol (more than 20 units a week) can cause unnecessary stress to your liver and in long-term, result in Alcoholic Liver Disease (ALD).',
                    'Alcoholic liver disease is the result of an overconsumption of alcohol that leads to a buildup of fats and scarring of the liver. It can be fatal.'
                ],
            ],

            [
                'heading'=>'What is Alcoholic Liver Disease?',
                'hasList'=>'nill',
                'para'=>[
                    'Excess amount of alcohol intake for prolonged period may harm liver. Liver disease due to alcohol is known as alcoholic liver disease. This usually manifests in three forms: hepatic steatosis (fatty liver), alcoholic hepatitis and hepatic cirrhosis.'
                ]
            ],

            [
                'heading'=>'How does alcohol damage liver?',
                'para'=>[
                    'Alcohol is metabolised in liver. During metabolic process there is generation of free radicals and oxidants which damage liver cells and other intracellular organelle. Thus they kill healthy liver cells and produce inflammation. These damaged cells initially become foamy leading to fatty liver, later on fibrosis occurs. Fibrosis might progress to cirrhosis which is irreversible damage to liver. Prolonged cirrhosis is a risk factor for liver cancer. Every patient might not go through every stage.'
                ],
                'list' => [
                    [
                        'hasList'=>'subHeading',
                        'list_heading' => 'There are three stages of ALD depending on the intensity of liver damage.',
                        'list_item' => [
                            [
                                'item_heading' => 'Fatty Liver',
                                'item_para' => 'The excess accumulation of fat inside the liver cells is the first step towards ALD. This is a fairly common condition in men and women who are regular drinkers. The condition is preventable and reversible when the alcohol consumption is minimized. Doctors would get an ultrasonography to identify the extent of fatty deposits.'
                            ],
                            [
                                'item_heading' => 'Alcoholic Hepatitis',
                                'item_para' => 'This stage includes acute inflammation of liver because of prolonged over-consumption of alcohol. Liver scarring, destruction of individual liver cells and subsequent liver failure are further complications developed. Common symptoms would include jaundice, fever, and enlargement in the liver and an abnormal increase in the white blood cell count. A liver biopsy would reveal how severe the condition is.'
                            ],
                            [
                                'item_heading' => 'Alcoholic Cirrhosis',
                                'item_para' => 'The normal liver tissue is completely replaced with scarred, fibrous tissue and regenerative nodules. The regular consumption of more than 60 g of alcohol in men and 20 g of alcohol in women increases the risk of developing acute cirrhosis. The symptoms include portal hypertension, excessive bleeding, kidney failure, an enlarged spleen and liver cancer.'
                            ]
                        ]
                    ],
                    [
                        'list_heading' => 'Following are the treatment aspects of alcoholic liver disease:',
                        'list_item' => [
                            [
                                'item_heading' => 'Abstinence',
                                'item_para' => 'The most important aspect of treatment in ALD is the immediate and total abstinence from alcohol. Drugs may be used to treat the symptoms of withdrawal.'
                            ],
                            [
                                'item_heading' => 'Good nutrition',
                                'item_para' => 'It is critical that the patient’s nutritional intake is adjusted to maintain a high-calorie, high-protein diet. Proteins and vitamin dietary supplements are prescribed. Vitamin B and K are administered. Potassium, magnesium and zinc are administered to those patients with decompensated liver disease.'
                            ],
                            [
                                'item_heading' => 'Hospitalization',
                                'item_para' => 'Patients with severe forms of alcoholic liver disease like alcoholic hepatitis or decompensated alcoholic liver cirrhosis with complications may require hospitalization.'
                            ],
                            [
                                'item_heading' => 'Liver transplantation',
                                'item_para' => 'Patients with advanced cirrhosis due to alcohol may require because liver transplantation improves survival rates in decompensated liver cirrhosis. However, most transplant centers require a documented period of 6-months of abstinence from alcohol before transplantation.'
                            ]
                        ]
                    ]
                ]
                
            ],
        ]
    ],
    
    'hepatitis' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Hepatitis Managment',
        'video' => "https://www.youtube.com/embed/UfqkFmpls8o?si=C6QkQ2MbKBrkVR8L",
        'content' => [
    
            // Section 0: Intro + Types
             [
                'heading' => "Hepatitis Managment",
                'para' => [
                    "Hepatitis is an inflammatory condition of the liver, which may often progress to dangerous complications. There are many types of Hepatitis and each has its own particular set of causes, symptoms, mode of contraction and treatment procedures."
                ],
                'list' => [
                    [
                        'hasList' => 'subHeading',
                        'list_heading' => 'Types of Hepatitis',
                        'list_item' => [
                            [
                                'item_heading' => 'Hepatitis A',
                                'item_para' => 'Hepatitis A virus infection causes this condition and is commonly seen in children. The Hepatitis A virus comes from food or water contaminated with the faeces of someone infected with Hepatitis A. This is not a chronic form of Hepatitis.'
                            ],
                            [
                                'item_heading' => 'Hepatitis B',
                                'item_para' => 'This is a chronic form of Hepatitis. It is spread through body fluid, such as blood, saliva and semen. The possible causes include use of drugs through injections, having sex with an infected partner and sharing razors or intimate articles. In India, the most common cause is transmission from infected mother to baby.'
                            ],
                            [
                                'item_heading' => 'Hepatitis C',
                                'item_para' => 'This is also a chronic form of Hepatitis. The most common causes are injection drug use or transfusion of blood products infected with the virus.'
                            ],
                            [
                                'item_heading' => 'Hepatitis D',
                                'item_para' => 'This virus is transmitted only to patients already infected with Hepatitis B virus. It is usually caused by puncture wounds or contact with infected blood.'
                            ],
                            [
                                'item_heading' => 'Hepatitis E',
                                'item_para' => 'This is the most common form of Hepatitis in adults. It occurs due to poor sanitation and ingestion of food or water contaminated with faeces of an infected person. Usually self-limited, but in pregnant women, especially in the 2nd or 3rd trimester, it carries high mortality risk.'
                            ]
                        ]
                    ]
                ]
            ],
    
            // Section 1: Acute Hepatitis
             [
                'heading' => "What is acute hepatitis?",
                'hasList' => 'none',
                'para' => [
                    "When the liver inflammation occurs rapidly and lasts for less than six months, it is known as ‘acute’ hepatitis. It usually manifests within days to weeks. The predominant symptom of acute hepatitis is jaundice (yellowish discolouration of eyes and urine) which is usually preceded by nausea, vomiting, malaise, fever and loss of appetite (prodromal symptoms). Most often acute hepatitis recovers fully after resolution of the inflammation. In rare cases, acute hepatitis may progress to acute liver failure which may be life threatening."
                ]
            ],
    
            // Section 2: Chronic Hepatitis
             [
                'heading' => "What is chronic hepatitis?",
                'hasList' => 'none',
                'para' => [
                    "When the inflammation of liver lasts for more than six months (usually months to years), it is called as ‘chronic’ hepatitis. Chronic hepatitis is often asymptomatic early in its course and is detected only by liver laboratory studies for screening purposes or to evaluate non-specific symptoms. As the inflammation progresses, patients can develop constitutional symptoms similar to acute hepatitis, including fatigue, nausea, vomiting, poor appetite, and joint pain. If left untreated, the chronic hepatitis may also cause some permanent damage to the liver that may progress to fibrosis and cirrhosis. Jaundice occurs typically in advanced disease."
                ]
            ],
    
            // Section 3: Prevention
             [
                'heading' => "Here are some things you can do in order to prevent viral hepatitis",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Avoid consuming contaminated food and water - Maintaining proper hygiene is very important in order to prevent viral hepatitis. Especially if you are living in or travelling to a developing country, you must avoid drinking local water, eating raw fruits and vegetables without washing them, having seafood or having ice.",
                        
                            "Avert contamination of blood - In order to prevent viral hepatitis due to blood contamination, sharing of razors, sharing of drug needles must be avoided. Using somebody else's toothbrush must also be avoided. Spilled blood should not be touched by anyone. It can become a cause of viral hepatitis in him/her due to blood contamination.",
                        
                            "Vaccinate yourself - For Hepatitis A and B, vaccines have been developed. You can safeguard yourself from these forms of hepatitis by vaccinating yourself. However, for Hepatitis C, D, and E, vaccines are yet to be developed."
                        ]
                        
                    ]
                ]
            ]
        ]
    ],

    'fatty-liver' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Fatty Liver Management',
        'video' => "",
        'content' => [
    
            // Section 0: Intro
            [
                'heading' => "Fatty Liver",
                'para' => [
                    "Fatty liver is a condition where excess fat is deposited on this organ. Also called steatosis, this condition happens when more than 5–10 percent of the weight of the liver is made up of fat.",
                    "Fatty liver is a common condition among people. A study from coastal regions of India found ~25% of healthy persons had fatty liver on ultrasound.",
                    "It can occur at all ages including childhood, with the highest prevalence in the 40–50 year age group. It is more common in patients who are obese and in diabetic patients."
                ],
                'list' => []
            ],
    
            // Section 1: Causes
            [
                'heading' => "What causes fatty liver?",
                'para' => [
                    "The most common cause of fatty liver is alcoholism. When the liver is unable to metabolize fat fast enough, or when there is excess accumulation of fat on the liver cells, the liver becomes fatty. However, intake of high-fat foods alone may not result in a fatty liver."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => "Other causes include:",
                        'list_item' => [
                            "Diabetes mellitus",
                            "Obesity or being overweight",
                            "Hyperlipidemia (high levels of fat in the blood)",
                            "Genetic reasons",
                            "Rapid loss of weight",
                            "Drugs such as aspirin, steroids, tamoxifen, tetracycline",
                            "Nutritional factors (overnutrition, severe malnutrition, total parenteral nutrition, or starvation diet)",
                            "Other health problems such as Hepatitis C infection, celiac sprue, and Wilson disease"
                        ]
                    ]
                ]
            ],
    
            // Section 2: Types
            [
                'heading' => "Types of Fatty Liver",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'subHeading',
                        'list_heading' => '',
                        'list_item' => [
                            [
                                'item_heading' => "Alcoholic fatty liver",
                                'item_para' => "This condition occurs with heavy alcohol consumption. Gastroenterologists recommend abstinence from alcohol for this condition to subside. Continued alcohol intake may lead to liver cirrhosis."
                            ],
                            [
                                'item_heading' => "Non-alcoholic fatty liver (NAFL)",
                                'item_para' => "One may develop fatty liver even without alcohol use. In this case, the liver is unable to process the fat in cells, causing them to build up on the organ. When more than 10% of the liver is made of fat, this condition is called NAFL."
                            ],
                            [
                                'item_heading' => "Non-alcoholic steatohepatitis (NASH)",
                                'item_para' => "When fatty liver is associated with inflammation in the liver, it is called NASH. This more advanced stage of NAFLD carries a higher risk of progressing to cirrhosis or hepatocellular carcinoma (HCC). Symptoms may include jaundice, vomiting, nausea, loss of appetite, and abdominal pain. Blood tests (LFT) may show raised enzyme levels. About 5–8% of the Indian population has NASH."
                            ],
                            [
                                'item_heading' => "Fatty liver during pregnancy",
                                'item_para' => "This occurs mainly in the third trimester. Symptoms include vomiting, nausea, pain in the right part of the abdomen, and jaundice."
                            ]
                        ]
                    ]
                ]
            ],
    
            // Section 3: Symptoms
            [
                'heading' => "Symptoms of Fatty Liver",
                'para' => [
                    "In the early stages (simple fatty liver), patients usually have no symptoms directly related to liver disease. Some may experience vague abdominal discomfort.",
                    "If the liver is inflamed (NASH), symptoms may include poor appetite, weight loss, abdominal pain, and disorientation."
                ],
                'list' => []
            ],
    
            // Section 4: Prevention
            [
                'heading' => "How can we prevent fatty liver disease?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Avoid alcohol or drink in moderation",
                            "Take medications for diabetes or high cholesterol",
                            "Do 30 minutes of exercise most days",
                            "Maintain a healthy weight",
                            "Avoid sugary and fatty meals; eat healthy food"
                        ]
                    ]
                ]
            ]
        ]
    ],

    'chronic' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Chronic Constipation',
        'video' => "", // no video provided
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Chronic Constipation",
                'para' => [
                    "Constipation is one of the biggest digestive complaints about people across the globe. Patients suffering from chronic constipation can go through some of the irritating symptoms such as a headache, bloating, irritation etc. Not to mention it is a time consuming and expensive problem to get rid of. It is estimated that each year few crores of Indians visit a doctor to address chronic constipation and buy drugs worth millions."
                ],
                'list' => []
            ],
    
            // Section 1: What is chronic constipation?
            [
                'heading' => "What is chronic constipation?",
                'para' => [
                    "There is no proper definition of chronic constipation. For some it could be irregular bowel movement for 7-8 days, for others it could be a difficulty of passing stools. While others could describe chronic constipation as something that feels like a bowel movement, but the stool doesn’t pass even after sitting for long.",
                    "A chronic patient with constipation can have small, hard or a combination of small and hard stool. One easy way to understand a chronic constipation symptom is the frequency of stool passing. For a constipation patient, the stool passes less than thrice a week and the tendency lasts for more than 6-7 months at stretch, if not treated."
                ],
                'list' => []
            ],
    
            // Section 2: Pain points
            [
                'heading' => "The pain point of chronic constipation",
                'para' => [
                    "Patients suffering from chronic constipation often undergo distress and anxiety due to lack of knowledge about their situation. Magnified fear about the root cause of the problem along with acute discomfort can make life difficult.",
                    "Constipation can slow down the performance of a person and restrain from engaging in recreational activities. It is not uncommon for a person to get into depression. It is therefore important to consult a doctor to address the problem."
                ],
                'list' => []
            ]
        ]
    ],

    'pancreas' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Pancreas Diseases',
        'video' => "", // no video provided
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Pancreas Diseases",
                'para' => [
                    "Acute pancreatitis is a serious condition where the pancreas becomes inflamed over a short period of time. Pancreatitis is a disease in which the pancreas becomes swollen and inflamed. During pancreatitis, the digestive enzymes of the pancreas become activated before they are released into the intestine and begin attacking the pancreas itself."
                ],
                'list' => []
            ],
    
            // Section 1: Types of Pancreatitis
            [
                'heading' => "What are the Types of Pancreatitis?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'subHeading',
                        'list_heading' => 'Types of Pancreatitis',
                        'list_item' => [
                            [
                                'item_heading' => 'Acute pancreatitis',
                                'item_para' => "A sudden inflammation of the pancreas. It may range from mild discomfort to a severe, life-threatening illness. Most people with acute pancreatitis recover completely after getting the right treatment. In severe cases, it can result in necrosis or death of the pancreatic tissue, bleeding into the gland, infection, and cyst formation. Severe pancreatitis can also harm other vital organs such as the heart, lungs, and kidneys."
                            ],
                            [
                                'item_heading' => 'Chronic pancreatitis',
                                'item_para' => "A long-lasting inflammation of the pancreas. Heavy alcohol drinking is an important cause. Damage to the pancreas from heavy alcohol use may not cause symptoms for many years, but then the person may suddenly develop severe pancreatitis symptoms."
                            ]
                        ]
                    ]
                ]
            ],
    
            // Section 2: Causes
            [
                'heading' => "What causes pancreatitis?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Gallstones",
                            "Heavy alcohol use",
                            "Certain medications",
                            "Infections",
                            "Trauma",
                            "Metabolic disorders",
                            "ERCP",
                            "Surgery",
                            "Unknown cause (idiopathic)",
                            "Long-time alcohol abuse",
                            "Hereditary disorders of the pancreas",
                            "Cystic fibrosis",
                            "High triglycerides",
                            "Tropical pancreatitis"
                        ]
                    ]
                ]
            ],
    
            // Section 3: Diagnosis
            [
                'heading' => "How is pancreatitis diagnosed?",
                'para' => [
                    "To diagnose acute pancreatitis, doctors measure levels in the blood of two digestive enzymes, amylase and lipase. High levels of these two enzymes strongly suggest acute pancreatitis."
                ],
                'list' => []
            ],
    
            // Section 4: Symptoms of Acute Pancreatitis
            [
                'heading' => "What are the symptoms of acute pancreatitis?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Upper abdominal pain that radiates into the back; it may be aggravated by eating, especially foods high in fat",
                            "Swollen and tender abdomen",
                            "Nausea and vomiting",
                            "Fever",
                            "Increased heart rate"
                        ]
                    ]
                ]
            ],
    
            // Section 5: Treatment of Acute Pancreatitis
            [
                'heading' => "How is acute pancreatitis treated?",
                'para' => [
                    "People with acute pancreatitis are typically treated with IV fluids and pain medications in the hospital. In some patients, the pancreatitis can be severe and they may need to be admitted to an intensive care unit (ICU). In the ICU, the patient is closely watched because pancreatitis can damage the heart, lungs, or kidneys.",
                    "Some cases of severe pancreatitis can result in death of pancreatic tissue. In these cases, surgery may be necessary to remove the dead or damaged tissue if an infection develops.",
                    "An acute attack of pancreatitis usually lasts a few days. An acute attack caused by gallstones may require removal of the gallbladder or surgery of the bile duct. After the gallstones are removed and the inflammation goes away, the pancreas usually returns to normal."
                ],
                'list' => []
            ],
    
            // Section 6: Symptoms of Chronic Pancreatitis
            [
                'heading' => "What are the symptoms of chronic pancreatitis?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Frequent episodes of pain in the upper abdomen that may radiate to the back",
                            "Weight loss",
                            "Diarrhoea",
                            "Steatorrhea (oily stools)",
                            "Backache",
                            "Diabetes mellitus"
                        ]
                    ]
                ]
            ],
    
            // Section 7: Treatment of Chronic Pancreatitis
            [
                'heading' => "How is chronic pancreatitis treated?",
                'para' => [
                    "Chronic pancreatitis can be difficult to treat. Doctors will try to relieve the patient's pain and improve the nutrition problems. Patients are generally given pancreatic enzymes and may need insulin. A low-fat diet may also help.",
                    "ERCP may be done to place a stent in the pancreas and to remove stones. Surgery may be done in some cases to help relieve abdominal pain, restore drainage of pancreatic enzymes or hormones, treat chronic pancreatitis caused by blockage of the pancreatic duct, or reduce the frequency of attacks.",
                    "Patients must stop smoking and drinking alcoholic beverages, follow their doctor's and dietitian's dietary advice, and take the proper medications in order to have fewer and milder attacks of pancreatitis."
                ],
                'list' => []
            ]
        ]
    ],
    'cbd' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'CBD Stone Disease',
        'video' => "", // no video provided
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Common Stone Disease",
                'para' => [
                    "The common bile duct (CBD) is the tube that connects gall bladder to the upper part of the small intestine (the duodenum). The function of CBD is to carry bile from the gallbladder and empty it into the duodenum. CBD is the distal continuation of the common hepatic duct, the tube that carries bile from the liver to the gall bladder. Gall bladder along with its duct (cystic duct), common hepatic duct, and CBD comprises of the ‘biliary system’."
                ],
                'list' => []
            ],
    
            // Section 1: CBD Stones
            [
                'heading' => "CBD Stones (Choledocholithiasis)",
                'para' => [
                    "Presence of stones in CBD is known as CBD stones or choledocholithiasis. There are two mechanisms of CBD stones:"
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Gallstones can sometimes come out of gall bladder into the CBD, and may get stuck there. About 10%-20% patients have concomitant CBD stones.",
                            "Occasionally stone may form de novo in the CBD. This usually occurs if CBD is narrow due to stricture."
                        ]
                    ]
                ]
            ],
    
            // Section 2: Symptoms of CBD Stone
            [
                'heading' => "What are the symptoms of CBD Stone?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Pain in the upper abdomen",
                            "Jaundice",
                            "Fever (indicates infection in the bile ducts known as cholangitis, which is life threatening)",
                            "Rarely, obstruction of pancreatic duct causing acute pancreatitis with severe pain, vomiting, fever, and distension"
                        ]
                    ]
                ]
            ],
    
            // Section 3: Treatment of CBD Stones
            [
                'heading' => "What is the Treatment for CBD Stones?",
                'para' => [
                    "CBD stones have to be physically removed and there is no medicine or drugs that can remove or dissolve these stones. The physical removal of CBD stones may be accomplished either by endoscopic method (with or without lithotripsy) or by surgical method (traditional or laparoscopic)."
                ],
                'list' => []
            ],
    
            // Section 4: Endoscopic Removal
            [
                'heading' => "How are CBD Stones Removed Endoscopically?",
                'para' => [
                    "The most widely used method for treating CBD stones is their endoscopic removal by ‘endoscopic retrograde cholangiopancreatography (ERCP)’.",
                    "A side-viewing endoscope is introduced through the mouth and positioned in the duodenum near the opening of CBD. A catheter injects dye to opacify the CBD, making stones visible under fluoroscopy. A wire basket is then used to catch and extract stones into the duodenum. A small cut may be made at the opening of CBD to aid stone extraction. A special balloon sweep may also be used to remove stone particles and completely clear the CBD."
                ],
                'list' => []
            ],
    
            // Section 5: Obstructive Jaundice
            [
                'heading' => "Obstructive Jaundice",
                'para' => [
                    "Obstructive jaundice is a particular type of jaundice and occurs when the essential flow of bile to the intestine is blocked and remains in the bloodstream. This might be due to blocked bile ducts caused by gallstones, or tumours of the bile duct which can block the area where the bile duct meets the duodenum.",
                    "Pancreatic cancer can also be a cause of blockages as it often occurs near to the ampulla of Vater. Other conditions include swelling of lymph glands, scar tissue, cysts, or infections which put pressure on the bile duct."
                ],
                'list' => []
            ],
    
            // Section 6: Symptoms of Obstructive Jaundice
            [
                'heading' => "What are the symptoms of obstructive jaundice?",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Yellowing of the skin and whites of the eyes",
                            "Paler stools",
                            "Darker urine",
                            "Intense itching",
                            "Other variable symptoms depending on underlying cause (including fatigue)"
                        ]
                    ]
                ]
            ],
    
            // Section 7: Causes of Obstructive Jaundice
            [
                'heading' => "What are the causes of obstructive jaundice?",
                'para' => [
                    "Obstructive jaundice occurs when there is a blockage of the flow of bile out of the liver. This results in excess bile being redirected into the blood, with incomplete excretion from the body. Bilirubin, a yellow component of bile, causes the characteristic yellow appearance of jaundice."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Stones in CBD (choledocholithiasis)",
                            "Tumors",
                            "Trauma",
                            "Cysts",
                            "Inflammation in the bile ducts",
                            "Cholelithiasis (gallstones)",
                            "Biliary stricture (narrowing of the bile duct)",
                            "Cancer of the gallbladder or pancreas",
                            "Cholangitis (infection or inflammation of CBD)",
                            "Congenital structural defects",
                            "Cysts of the bile duct",
                            "Lymph node enlargement",
                            "Pancreatitis",
                            "Parasitic infection",
                            "Trauma including surgical complications"
                        ]
                    ]
                ]
            ],
    
            // Section 8: Risk Factors
            [
                'heading' => "Risk factors for Obstructive Jaundice",
                'para' => [
                    "A number of factors increase the risk of developing obstructive jaundice. Not all people with risk factors will get obstructive jaundice."
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Cholelithiasis (gallstones)",
                            "Abdominal injury",
                            "Pancreatic cancer",
                            "Tumors in the area of the common bile duct"
                        ]
                    ]
                ]
            ],
    
            // Section 9: Treatment of Obstructive Jaundice
            [
                'heading' => "Treatment of Obstructive Jaundice",
                'para' => [
                    "Treatment depends on the cause of the obstruction. Options may include surgical resection, ERCP, or Percutaneous Transhepatic Cholangiography (PTC) with Percutaneous Biliary Drainage (PTBD). These procedures allow drainage of bile that has built up in the liver."
                ],
                'list' => []
            ]
        ]
    ],
    'intestinal' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Intestinal Disease',
        'video' => "", // no video provided
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Intestinal Disease",
                'para' => [
                    "The small and large intestines may be affected by infectious, autoimmune, and physiological states. Inflammation of the intestines is called enterocolitis, which may lead to diarrhea. Acute conditions affecting the bowels include infectious diarrhea and mesenteric ischaemia."
                ],
                'list' => []
            ],
    
            // Section 1: Symptoms
            [
                'heading' => "Symptoms of Intestinal Disease",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Diarrhea",
                            "Fatigue",
                            "Abdominal pain and cramping",
                            "Blood in your stool",
                            "Reduced appetite",
                            "Unintended weight loss"
                        ]
                    ]
                ]
            ],
    
            // Section 2: Types of Intestinal Diseases
            [
                'heading' => "Types of Intestinal Diseases",
                'para' => [],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Enteritis",
                            "Colitis",
                            "Hemorrhoids",
                            "Anal Fissure",
                            "Intestinal Tuberculosis (TB)",
                            "Malabsorption and Diarrhea",
                            "Celiac Disease",
                            "Irritable Bowel Syndrome",
                            "Inflammatory Bowel Disease",
                            "Crohn’s Disease",
                            "Ulcerative Colitis",
                            "Intestinal Bleeding",
                            "Intestinal Strictures",
                            "Polyps",
                            "Anorectal Dyssenergia",
                            "Angioectasias",
                            "Intestinal Cancers",
                            "Lymphoma"
                        ]
                    ]
                ]
            ]
        ]
    ],
    
    'anorectal' => [
        'banner-image' => 'images/hero-banner.jpg',
        'header' => 'Anorectal Dyssynergia',
        'video' => "https://www.youtube.com/embed/vSDYTR4ROkI?si=gNpIAf7bxCDvT277", // no video provided
        'content' => [
    
            // Section 0: Introduction
            [
                'heading' => "Anorectal Dyssynergia",
                'para' => [
                    "Biofeedback therapy has been found extremely useful, especially in patients with constipation who have anorectal dyssynergia.",
                    "The therapy is a technique of stool evacuation by balloon expulsion test with the help of computer-assisted software in real-time."
                ],
                'list' => []
            ],
    
            // Section 1: Treatment Outcomes
            [
                'heading' => "Biofeedback Therapy Success",
                'para' => [
                    "Most patients were on two or more laxatives and symptomatic for a median of three years (range 1–20 years).",
                    "A success rate of 70% was seen with biofeedback therapy, with most patients doing well even after discontinuation of laxatives.",
                    "Younger patients showed a much better response, with success rates of up to 82%."
                ],
                'list' => []
            ],
    
            // Section 2: Colonoscopy Findings
            [
                'heading' => "Colonoscopy Evaluation",
                'para' => [
                    "Interestingly, 88% of the patients had undergone prior colonoscopy for evaluation of constipation.",
                    "More than 90% had normal findings on visual inspection of colon alone."
                ],
                'list' => []
            ],
    
            // Section 3: Causes of Constipation
            [
                'heading' => "Causes of Constipation in Patients",
                'para' => [
                    "After evaluating the cause of constipation, the following distribution was observed:"
                ],
                'list' => [
                    [
                        'hasList' => 'points',
                        'list_heading' => '',
                        'list_item' => [
                            "Incoordination of anorectal function (dyssynergia) – 56%",
                            "Slow transit constipation – 15%",
                            "Normal transit constipation",
                            "IBS-related constipation"
                        ]
                    ]
                ]
            ],
    
            // Section 4: Advanced Testing & Personalized Care
            [
                'heading' => "Advanced Testing and Management",
                'para' => [
                    "Using advanced tests like anorectal manometry, colonic transit studies, and MR defecography, four types of constipation can be diagnosed.",
                    "Anorectal dyssynergia and irritable bowel syndrome-related constipation can be effectively managed.",
                    "Patients are offered personalised and directed treatment, which vastly improves outcomes and greatly enhances satisfaction."
                ],
                'list' => []
            ]
        ]
    ],
    
    
    

];


?>