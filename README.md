# 📄 Inscription
# Sur une seule VM 
## Installer git 
```
sudo apt-get install git
```
## Récupérez le projet github
```
git clone https://github.com/Losange2/Inscription-BTS-public.git
cd Inscription-BTS-public/
```
## Puis faites ça sur les fichiers pour mettre les droits sur les scripts d'installation
```
sudo chmod +x installationdb.sh
sudo chmod +x installationprojet.sh
```
## Puis lancer les scripts
```
sudo ./installationdb.sh
sudo ./installationprojet.sh
```

# Sur deux VM 

# Sur la première VM
## Installer git 
```
sudo apt-get install git
```
## Récupérez le projet github
```
git clone https://github.com/Losange2/Inscription-BTS-public.git
cd Inscription-BTS-public/
```
## Puis faites ça sur le fichier pour mettre les droits sur les scripts d'installation
```
sudo chmod +x installationdb.sh
```
## Puis lancer le script
```
sudo ./installationdb.sh
```
# Sur la deuxieme vm
## Installer git 
```
sudo apt-get install git
```
## Récupérez le projet github
```
git clone https://github.com/Losange2/Inscription-BTS-public.git
cd Inscription-BTS-public/
```
## Puis faites ça sur le fichier pour mettre les droits sur les scripts d'installation
```
sudo chmod +x installationprojet.sh
```
## Puis lancer le script
```
sudo ./installationprojet.sh
```