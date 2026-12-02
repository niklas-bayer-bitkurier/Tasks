# Projektstruktur

```text
Tasks/
├── public/
│   └── index.php
├── src/
│   ├── Controller/
│   │   ├── TaskController.php
│   │   └── UserController.php
│   ├── Repository/
│   │   ├── TaskRepository.php
│   │   └── UserRepository.php
│   ├── Model/
│   │   ├── Task.php
│   │   └── User.php
│   ├── Core/
│   │   ├── Request.php
│   │   ├── Response.php
│   │   └── Router.php
│   └── Database/
│       └── Database.php
├── config/
│   ├── bootstrap.php
│   └── database.php
├── tests/
└── README.md
```

### Anwendungsfalldiagramm
![](diagrams/use-case-diagram.svg)

### Klassendiagramm
![](diagrams/class-diagram.svg)

### Relationenschema
![](diagrams/relation-diagram.svg)
