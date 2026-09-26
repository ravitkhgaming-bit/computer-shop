# ហាងកុំព្យូទ័រ ខេមបូតេក (Kambotech Computer Shop)

គេហទំព័រហាងលក់កុំព្យូទ័រ សាងសង់ដោយ PHP + HTML/CSS សុទ្ធ គ្មានក្របខ័ណ្ឌ (framework)
A computer shop website built with plain PHP + HTML/CSS, no framework.

## រចនាសម្ព័ន្ធ (Folder Structure)

```
computer-shop/
├── index.php              ទំព័រដើម (Homepage)
├── products.php            ទំព័រទំនិញ + តម្រង (Products page + filter)
├── about.php                ទំព័រអំពីយើង (About page)
├── contact.php              ទំព័រទំនាក់ទំនង + ទម្រង់ (Contact page + form)
├── includes/
│   ├── header.php           ក្បាលទំព័រ + ម៉ឺនុយ (Shared header + nav)
│   ├── footer.php            ជើងទំព័រ (Shared footer)
│   └── config.php            ការកំណត់គេហទំព័រ (Site settings — name, phone, hours...)
├── data/
│   └── products.php          ទិន្នន័យទំនិញ (Product data array)
├── assets/
│   ├── css/style.css         រចនាប័ទ្ម (All styling)
│   └── img/                  រូបភាព (Product images — add your own)
└── README.md
```

## គោលការណ៍រចនា (Design Principles)

- **ការបំបែកជាផ្នែកៗ (Separation of concerns):** ទិន្នន័យ (`data/`), ការកំណត់ (`includes/config.php`),
  និងផ្នែកបង្ហាញ (`.php` pages) ត្រូវបានញែកដាច់ពីគ្នា ដើម្បីងាយស្រួលកែប្រែ។
- **Reusable includes:** header/footer ត្រូវបាន `require` ចូលរាល់ទំព័រ ដូច្នេះការផ្លាស់ប្តូរម៉ឺនុយធ្វើតែមួយកន្លែង។
- **គ្មានទិន្នន័យ hard-code ក្នុង HTML:** ទំនិញ និងព័ត៌មានហាង ស្ថិតនៅក្នុងឯកសារដាច់ដោយឡែក ងាយកែប្រែ/តភ្ជាប់ទិន្នន័យបញ្ជាក់ (database) នាពេលក្រោយ។

## របៀបដំណើរការ (How to Run)

```bash
cd computer-shop
php -S localhost:8000
```

បន្ទាប់មកបើក `http://localhost:8000` លើកម៉្មវិធីរុករក។
Then open `http://localhost:8000` in your browser.

## ការបន្ថែមទំនិញថ្មី (Adding a New Product)

បើកឯកសារ `data/products.php` ហើយបន្ថែម array ថ្មីតាមគំរូដែលមានស្រាប់ ដោយផ្តល់ `id` ថ្មីមិនស្ទួន។
Open `data/products.php` and add a new array entry following the existing pattern, with a unique `id`.

## ការកែប្រែព័ត៌មានហាង (Editing Shop Info)

ព័ត៌មានទូទៅដូចជា ឈ្មោះហាង, លេខទូរស័ព្ទ, អាសយដ្ឋាន, ម៉ោងបើក ស្ថិតនៅក្នុង `includes/config.php`។
General info like shop name, phone, address, and hours lives in `includes/config.php`.

## ចំណុចដែលអាចអភិវឌ្ឍបន្ថែម (Possible Next Steps)

- ភ្ជាប់មូលដ្ឋានទិន្នន័យ MySQL ជំនួស array ថេរ (Connect a MySQL database instead of a static array)
- បន្ថែមប្រព័ន្ធកន្ត្រកទិញទំនិញ (Add a shopping cart system)
- ភ្ជាប់ទម្រង់ទំនាក់ទំនងជាមួយ email ឬ Telegram bot (Wire the contact form to email or a Telegram bot)
- ប្រព័ន្ធគ្រប់គ្រងសម្រាប់អ្នកគ្រប់គ្រង (Admin panel for managing products)
