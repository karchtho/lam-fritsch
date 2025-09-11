# L'Ami Fritsch

Ceci est la version quasi-complète avec backend du projet de DPMN 2025. Il fonctionne actuellement
webvm1, sous OS linux, avec multipass. 

**Ne pas oublier d'ajouter les fichier config/config.php et include/db.php. Le premier donne des clefs api, le deuxième donne les infos de connections à la bdd.**
Le fichier de config et le suivant : 

```bash
# Nom de la VM
VM_NAME="webvm1"

# Projet
PROJECT_NAME="lami-fritsch"

#Virtual host
VHOST_DOMAIN="lami-fritsch.local"

# Git
GIT_USER_NAME="à remplir"
GIT_USER_EMAIL="à remplir@gmail.com"
GITLAB_REPO="git@gitlab.com:kitadeve/lami-fritsch.git"
GITHUB_REPO=""

# Ressources VM
CPUS=2
MEM="4G"
DISK="15G"

# MySQL/phpMyAdmin
DB_USER="à remplir"
DB_PASS="à remplir"
DB_NAME="restaurant"
PHPMYADMIN_PASS="phpmyadmin"
```