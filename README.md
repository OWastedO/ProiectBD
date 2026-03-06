# Biblioteca Digitala - Sistem Gestiune Edituri si Carti

Acest proiect reprezinta o aplicatie web dezvoltata in PHP, destinata administrarii unei biblioteci digitale. Permite utilizatorilor gestionarea complexa a cartilor, editurilor si a librariilor, demonstrand lucrul avansat cu baze de date relationale (SQL Server).

## Arhitectura Bazei de Date

Baza de date relationala este nucleul acestei aplicatii. A fost proiectata pentru a minimiza redundanta si a asigura integritatea datelor.

### Tabele si Relatii
Schema cuprinde 5 tabele principale si 2 tabele de legatura:
1. **Autor:** Informatii despre scriitori (Nume, Prenume, Nationalitate, Data Nasterii).
2. **Categorie:** Clasificarea cartilor (Poezie, Roman, etc.).
3. **Editura:** Datele caselor editoriale.
4. **Carte:** Tabela centrala, care reuneste informatiile. Contine relatii de tip 1:N (Many-to-One) cu tabelele Editura si Categorie (o editura sau categorie poate avea mai multe carti).
5. **Librarie:** Locatiile fizice de distributie.

Relatiile de tip N:M (Many-to-Many) sunt rezolvate prin tabelele de asocieri:
* **Autor_Carte:** O carte poate avea mai multi autori, un autor are mai multe carti. Include atributul specific procent_vanzari.
* **Librarie_Carte:** Disponibilitatea cartilor in librarii, gestionand si pret_librarie.

### Constrangeri de Integritate
Pentru a asigura corectitudinea datelor, au fost adaugate urmatoarele constrangeri la nivel de baza de date:
* **PRIMARY KEY:** Pe fiecare tabela pentru identificare unica.
* **FOREIGN KEY:** Pentru a mentine coerenta datelor intre carti, categorii, edituri, librarii si autori.
* **UNIQUE:** Pentru numele categoriilor si editurilor, prevenind duplicatele.
* **CHECK:** * Validari de format: adrese de email si numere de telefon.
  * Validari logice: anul aparitiei cartii trebuie sa fie intre 1500 si anul curent; data nasterii autorului trebuie sa fie in trecut; preturile si procentele trebuie sa fie valori pozitive/valide.

## Functionalitati Implementate

Aplicatia ofera o interfata vizuala securizata cu un sistem de Login, avand acces la urmatoarele functionalitati de administrare (CRUD):

* **Gestiune Edituri:** Formular pentru adaugarea, modificarea si stergerea informatiilor despre edituri.
* **Gestiune Carti:** Interfata completa de administrare a cartilor. Formularul utilizeaza dropdown-uri populate dinamic din baza de date pentru selectarea Editurii si Categoriei, evitand introducerea manuala a cheilor externe si prevenind erorile utilizatorului.

## Interogari si Rapoarte

Aplicatia genereaza rapoarte dinamice, utilizand cod SQL complex executat prin extensia PDO. Parametrii interogarilor sunt preluati direct din formularele interfetei.

* **Interogari Simple (cu structuri JOIN):**
  * Vizualizarea catalogului complet: Combina tabelele Carte, Editura si Categorie. Include filtrare variabila dupa Anul Aparitiei.
  * Corelarea Autorilor cu procentele de vanzari per Carte.
  * Generarea listelor cu cartile disponibile in Librarii.
  
* **Interogari Complexe (cu Subcereri):**
  * Extragerea pretului mediu calculat pe fiecare categorie de carte in parte.
  * Afisarea cartilor care depasesc media de pret generala.
  * Calculul valorii totale a stocului (SUM) pentru fiecare Librarie.
  * Afisarea editurilor care au publicat carti cu un pret mai mic decat pragul introdus de utilizator in interfata (filtru complex dinamic).

## Tehnologii 
* **Back-end:** PHP (extensia PDO pentru protectie impotriva SQL Injection)
* **Baza de date:** Microsoft SQL Server
* **Front-end:** HTML5, CSS3
