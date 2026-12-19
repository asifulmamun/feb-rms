# File structure

```
feb-rms/
├── AGENTS.md                  agent guide (main agent file)
├── CLAUDE.md                  links to AGENTS.md
├── README.md                  what it is and how to run it
├── .gitattributes             line ending normalisation
├── index.php                  test page: echoes session user, form posting to missing signup.php
├── documentation.php          empty placeholder
├── resultsfeb.php             author's plain-text notes on folders and libraries (not PHP code)
├── configaration/
│   ├── config.php             DB variables, feb_sitepath()
│   └── connect.php            mysqli connection, used by admin pages
├── admin/
│   ├── index.php              echoes "welcome dashboard"
│   ├── admin.php              admin login check, sets session, redirects to dashboard
│   ├── dashboard.php          placeholder dashboard
│   ├── style.css              admin helper styles
│   └── install/
│       ├── index.php          DB check, redirects to success.php or failled.php
│       ├── success.php        DB connected page with "Install Now"
│       ├── failled.php        DB failed page with help text
│       ├── install.php        first-admin form
│       ├── install-proccess.php  creates admin table and first admin
│       ├── init.php           include paths for the installer
│       ├── super-connect.php  mysqli connection for the installer
│       ├── header.php         HTML head, CSS links
│       ├── footer.php         JS links, picks page script by $page_name
│       ├── success-js.php     success progress bar
│       ├── failled-js.php     failure progress bar
│       ├── install-js.php     install form validation
│       └── style.css          installer styles
├── assest/
│   ├── css/                   bootstrap.min, font-awesome.min, animate.min, style.css
│   ├── fonts/                 Font Awesome and Glyphicons font files
│   └── js/                    jquery.min, jquery-ui.min, bootstrap.min, wow.js, main.js (starts WOW)
├── skills/
│   └── task-log-manage/SKILL.md
└── docs/
    ├── index.md               docs map
    ├── project-analysis.md
    ├── architecture.md
    ├── structure.md           this file
    ├── plans/index.md
    ├── tasks/index.md
    └── logs/index.md          plus one file per log
```

Folder and file names keep the original spellings (`assest`, `configaration`, `failled`, `proccess`) because the code refers to them.
