# សំណើប្ដូរ LK Valuation Map ទៅជាប្រព័ន្ធ Dynamic

**ស្ថានភាពបច្ចុប្បន្ន៖** Valuation CRUD, Imports, Review, Publish និងការភ្ជាប់ផែនទីទៅ PostgreSQL ត្រូវបានអនុវត្តរួច។ [មើលសេចក្ដីណែនាំប្រើ Admin និងបន្ថែមទិន្នន័យ](valuation-map-admin-guide.md)។ ប្រភព និងប្រភេទរក្សាទុកជាមួយ Record/Import; គ្មាន Sources/Types CRUD ដាច់ដោយឡែកនៅដំណាក់កាលនេះ។ Saved Reports តាមគណនីនៅជាសំណើបន្ថែម។ ខ្លឹមសារខាងក្រោមជាសំណើដើមមុនការអនុវត្ត។

## គោលដៅ

ធ្វើឱ្យទិន្នន័យពី `DCxAnalytics_LK_Price_Map.html` និង `LK Valuation.kmz.kml` អាចគ្រប់គ្រងតាម Admin និងរក្សាទុកក្នុង PostgreSQL។ Frontend អានទិន្នន័យដែលបានផ្សព្វផ្សាយតាម Laravel API ជំនួសឯកសារ JSON ថេរ។ រក្សា UI ផែនទី និងការគណនាប៉ាន់ប្រមាណដែលមានស្រាប់ជាមូលដ្ឋាន។

នេះជាសំណើសម្រាប់អនុម័ត មិនមែនមុខងារដែលបាន Implement រួច។ ការពិនិត្យនេះមិនបានប្ដូរ Application Code ឬ Database ទេ។

## ស្ថានភាពបច្ចុប្បន្ន

- Frontend មានការចុចផែនទី Filter ឆ្នាំ/ប្រភេទ/តម្លៃ ការប៉ាន់ប្រមាណ Drawing និង Export រួចហើយ។
- Laravel បញ្ជូន `valuations.json` និង `parcels.geojson` ជាឯកសារ។ Records មិននៅក្នុង Database របស់ Application ហើយគ្មាន Admin CRUD សម្រាប់វា។
- មានកំណត់ត្រាផ្គត់ផ្គង់ 21,702 និង Reference Polygons 4,201។ ចំនួននេះមិនបញ្ជាក់ថាជាប្រតិបត្តិការលក់ឯករាជ្យដែលបានផ្ទៀងផ្ទាត់ទាំងអស់ទេ។
- Shapes ដែលអ្នកប្រើគូររក្សាទុកតែនៅ Browser តាម `localStorage`។

Source៖ [Controller](../app/Http/Controllers/ValuationMapController.php), [Frontend](../public/main/js/valuation-map.js), [Calculation Engine](../public/main/js/valuation-map-engine.js), [Dataset Notes](../resources/data/valuation-map/README.md)។

## Module ចាំបាច់សម្រាប់ Admin

| Menu | អ្វីបុគ្គលិកអាចធ្វើ | អ្វី Frontend ទទួលបាន |
| --- | --- | --- |
| Valuation Records | List/Search/Create/Edit; ជ្រើសទីតាំងលើផែនទី; គ្រប់គ្រងស្ថានភាព និង Archive | Points, ព័ត៌មានអចលនទ្រព្យ និង Comparables ពី Database |
| Import Center | Import ទិន្នន័យ JSON/CSV ដែលអនុម័ត; មើល Preview; ពិនិត្យជួរទិន្នន័យខុស និងអាចស្ទួន; បញ្ចូលជាបាច់ដោយមានរបាយការណ៍លទ្ធផល | អាចធ្វើបច្ចុប្បន្នភាពទិន្នន័យដោយមិនកែ HTML ឬ JavaScript |
| Reference Boundaries | Import KML/GeoJSON; មើល/កែឈ្មោះ និង Geometry; Review/Publish/Archive | ស្រទាប់ Polygon អានពី Database; បន្តបញ្ជាក់ថាជាព្រំដែនយោង |
| Valuation Types | គ្រប់គ្រងប្រភេទរបស់ទិន្នន័យវាយតម្លៃ និង Mapping ដែលអនុម័តទៅប្រភេទមានស្រាប់ | Filter ប្រភេទបង្កើតពីទិន្នន័យពិត; មិនសន្មត់ថាប្រភេទ Rental និង Valuation ដូចគ្នា |
| Sources & Dataset Versions | ប្រភព ថ្ងៃប្រមូល កាលបរិច្ឆេទ Import អ្នកទទួលខុសត្រូវ និងកំណែ Dataset | បង្ហាញប្រភព/កាលបរិច្ឆេទ/កំណែច្បាស់ និងដឹងថាទិន្នន័យចុងក្រោយមកពីណា |
| Review & Publication | Draft → Review → Published; កត់ត្រាអ្នកអនុម័ត និងហេតុផលកែប្រែ | Public API បង្ហាញតែទិន្នន័យ Published; Draft មិនលេចលើ Website |

ប្រវត្តិ Import និង Change Log គួរមានក្នុងដំណាក់កាលដំបូង ដើម្បីដឹងថានរណាកែអ្វី និង Dataset ណាធ្លាប់បានផ្សព្វផ្សាយ។ Archive ជួយរក្សាប្រវត្តិ ជំនួសការលុបកំណត់ត្រាដែលបានប្រើក្នុងរបាយការណ៍។

## ទិន្នន័យដែលត្រូវរក្សាទុក

កំណត់ត្រាវាយតម្លៃ៖ លេខករណី, អាសយដ្ឋាន, Latitude/Longitude, ឆ្នាំឬកាលបរិច្ឆេទដែលមានប្រភព, ប្រភេទអចលនទ្រព្យ, តម្លៃ USD/m², ទំហំ m², តម្លៃវាយតម្លៃសរុប USD, ប្រភព, Import Batch, ស្ថានភាព, អ្នកបង្កើត/កែ/អនុម័ត និងពេលវេលា។

ត្រូវរក្សា Unknown Year ជា Unknown ជំនួសការបង្កើតកាលបរិច្ឆេទថ្មី។ បំបែក Valuation Opinion ចេញពី Asking Price និង Recorded Sale Price។ Flag ករណីអាចស្ទួនសម្រាប់ពិនិត្យ; កុំលុបឬបញ្ចូលរួមតាមលេខករណីតែមួយដោយស្វ័យប្រវត្តិ។

តារាងដែលអាចបន្ថែម៖ `valuation_records`, `valuation_types`, `valuation_sources`, `valuation_imports`, `valuation_boundaries`, `valuation_dataset_versions` និង Change Log។ Geometry អាចប្រើ GeoJSON ជាដំបូង; PostGIS ជាជម្រើសបើត្រូវការសំណួរភូមិសាស្ត្រកម្រិតខ្ពស់។

## ការងារ Backend/API

- Query PostgreSQL សម្រាប់ Filter, Search, Map Bounds, Record Details និង Summary Statistics។ ប្រើ Cache/Clustering តាមតម្រូវការ ដើម្បីកុំផ្ទុកទិន្នន័យទាំងអស់រាល់ពេលផ្លាស់ទីផែនទី។
- ប្រើ Published Dataset ដូចគ្នាសម្រាប់ Points, Counts, Comparables និង Estimate។ រក្សាវិធីគណនាបច្ចុប្បន្ន និងប្រៀបធៀបលទ្ធផលមុន/ក្រោយការផ្លាស់ប្ដូរ។
- ឱ្យការគណនាសម្រាប់របាយការណ៍ដែលរក្សាទុកធ្វើនៅ Backend ហើយកត់ Dataset Version, Inputs និងវិធីគណនា ដើម្បីអាចពន្យល់លទ្ធផលក្រោយមកបាន។
- ពេល Publish ត្រូវធ្វើបច្ចុប្បន្នភាព Dataset Version និង Cache ដើម្បីឱ្យការអានបន្ទាប់ពី Frontend ទទួលទិន្នន័យថ្មី។ កំណត់ Refresh Behavior ឱ្យច្បាស់; មិនចាំបាច់មាន WebSocket សម្រាប់មុខងារដំបូង។
- ផ្ដល់សិទ្ធិតាមតួនាទី និងការពារទាំង Route និងការចូលប្រើ Record។ ពង្រីក Permission Catalog មានស្រាប់សម្រាប់ View/Create/Update/Delete និងកំណត់ច្បាស់ថាអ្នកណា Import/Publish បាន។
- កំណត់ Fields ណាអនុញ្ញាតឱ្យបង្ហាញសាធារណៈ និង Fields ណាសម្រាប់បុគ្គលិក។ Public Map នៅតែអាចមើលបានសម្រាប់ភ្ញៀវទាំងអស់ តាម Scope ដែលបានសម្រេចរួច។

រក្សាឈ្មោះ Method `index`, `data`, `parcels` និង Route ដែលមានស្រាប់តាមដែលអាចធ្វើបាន។ ប្ដូរផ្នែកផ្ដល់ទិន្នន័យខាងក្នុងពី File ទៅ Database ជាមួយការផ្ទៀងផ្ទាត់ API Contract ដើម្បីរក្សាអ្នកប្រើ និង Frontend ដើម។

## ដំណាក់កាលបន្ទាប់សម្រាប់ User Account

បន្ថែម **My Parcels / My Valuation Reports** ប្រសិនបើមេអនុម័ត៖ រក្សាទុក Shapes និងរបាយការណ៍តាមគណនី មើលពីឧបករណ៍ផ្សេង និង Export PDF។ បន្ថែម Ownership checks ដើម្បីឱ្យអ្នកប្រើមើលតែ Shapes/Reports របស់ខ្លួន។ ភ្ញៀវអាចបន្តមើល Public Map និងសាកល្បងឧបករណ៍ដោយមិនចាំបាច់ Login។

## លំហូរប្រើប្រាស់ពិត

បុគ្គលិក Import ឬ Create Record → ពិនិត្យទិន្នន័យ → អ្នកមានសិទ្ធិ Publish → Laravel API អាន PostgreSQL → ផែនទី និងតម្លៃប៉ាន់ប្រមាណប្រើ Dataset ដែលបានផ្សព្វផ្សាយ។

Dynamic មានន័យថាទិន្នន័យអាចធ្វើបច្ចុប្បន្នភាពតាម Backend។ តម្លៃទីផ្សារមិនអាចធ្វើបច្ចុប្បន្នភាពដោយខ្លួនឯងទេ៖ ត្រូវមានបុគ្គលិកផ្ដល់ទិន្នន័យ ឬប្រភព/API ដែលក្រុមហ៊ុនបានអនុម័ត។

## លក្ខខណ្ឌទទួលការងារ

1. Import ទិន្នន័យដែលមានស្រាប់ដោយផ្ទៀងផ្ទាត់ចំនួន Record និងការផ្គូផ្គង Fields; មានរបាយការណ៍បញ្ជាក់កំណត់ត្រាខ្វះ/ខុស/អាចស្ទួន។
2. Admin អាចបង្កើត និងកែ Record ពិតបាន; Draft មិនលេចសាធារណៈ។
3. Publish ឬ Archive ប្ដូរលទ្ធផល Frontend និង Summary តាម Dataset Version ដោយមិនកែ Source File។
4. Filter និងការគណនាប៉ាន់ប្រមាណត្រូវគ្នាជាមួយលទ្ធផលគំរូចាស់នៅពេលប្រើ Dataset ដូចគ្នា។
5. អ្នកគ្មានសិទ្ធិមិនអាចកែ/Import/Publish បាន ទោះបីចូល Route ផ្ទាល់ក៏ដោយ។
6. គម្រោង Rental និង Workflow ផ្សេងដែលមានស្រាប់បន្តដំណើរការ។

## អត្ថបទស្នើមេ

> «យើងស្នើប្ដូរផែនទី LK Valuation ពីទិន្នន័យក្នុងឯកសារ HTML/JSON ទៅ PostgreSQL ហើយបន្ថែម Admin សម្រាប់គ្រប់គ្រងកំណត់ត្រាវាយតម្លៃ Import ទិន្នន័យ គ្រប់គ្រងព្រំដែនយោង និងអនុម័តការផ្សព្វផ្សាយ។ Frontend នឹងអានទិន្នន័យពី Backend ដូច្នេះពេលមានការធ្វើបច្ចុប្បន្នភាព មិនចាំបាច់កែ Source File ទៀតទេ។ ការរក្សាទុក Shapes និងរបាយការណ៍តាមគណនីអាចធ្វើនៅដំណាក់កាលបន្ទាប់។»
