# Config Folder (www)

This is customer configuration folder (CUSTOMER_CONFIG_DIRECTORY in .env.customer.id) and contains respective details. e.g. Customer.ConfigSet.1

- Private / Public The folder name represent the config is for private / public request

## Folder inside Private / Public Folder for Customer.ConfigSet.1

- **Dropbox** Folder for storing files like media files etc.
- **Route** Folder containing Routes config files
- **Serving** Folder containing reponse files
- **Sql** Folder containing SQL config files

### Dropbox Folder

Place to save files in filesystem as per customer id.

### Route Folder

Contaions group wise below 2 folders which in turn carry HTTP method based route files.

- **DataModification**
- **DataRetrival**

### Serving Folder

Contains below 3 folders for static or dynamic reponse

- **HTML**
- **PHP**
- **XSLT**

### Sql Folder

- **Sql/DataModification**
- **Sql/DataRetrival**

> Both contains respective HTTP method folder where config files are present.

## Contributing

Issues and feature request are welcome.<br />
Feel free to share them on [issues page](https://github.com/shames11/OpenSwoole-Microservices/issues)

## Author

- **Ramesh N. Jangid (Sharma)**

Github: [@shames11](https://github.com/shames11)

## License

Copyright © 2026 [Ramesh N. Jangid (Sharma)](https://github.com/shames11).<br />
This project is [MIT](License) licensed.
