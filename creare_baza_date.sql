USE [Proiect]
GO

-- Creare Tabele
CREATE TABLE [dbo].[Autor](
	[AutorID] [int] IDENTITY(1,1) NOT NULL PRIMARY KEY,
	[nume] [varchar](50) NOT NULL,
	[prenume] [varchar](50) NOT NULL,
	[nationalitate] [varchar](50) NOT NULL,
	[data_nasterii] [date] NULL CHECK ([data_nasterii] < getdate())
);

CREATE TABLE [dbo].[Categorie](
	[CategorieID] [int] IDENTITY(1,1) NOT NULL PRIMARY KEY,
	[denumire] [varchar](100) NOT NULL UNIQUE,
	[descriere] [varchar](300) NOT NULL
);

CREATE TABLE [dbo].[Editura](
	[EdituraID] [int] IDENTITY(1,1) NOT NULL PRIMARY KEY,
	[nume] [varchar](100) NOT NULL UNIQUE,
	[adresa] [varchar](200) NOT NULL,
	[telefon] [varchar](20) NOT NULL CHECK ([telefon] like '[0-9]%'),
	[email] [varchar](100) NULL CHECK ([email] like '%@%.%')
);

CREATE TABLE [dbo].[Librarie](
	[LibrarieID] [int] IDENTITY(1,1) NOT NULL PRIMARY KEY,
	[nume] [varchar](100) NOT NULL,
	[oras] [varchar](100) NOT NULL,
	[adresa] [varchar](200) NOT NULL
);

CREATE TABLE [dbo].[Carte](
	[CarteID] [int] IDENTITY(1,1) NOT NULL PRIMARY KEY,
	[EdituraID] [int] NOT NULL FOREIGN KEY REFERENCES [dbo].[Editura] ([EdituraID]),
	[CategorieID] [int] NOT NULL FOREIGN KEY REFERENCES [dbo].[Categorie] ([CategorieID]),
	[titlu] [varchar](200) NOT NULL,
	[an_aparitie] [int] NOT NULL CHECK ([an_aparitie] >= 1500 AND [an_aparitie] <= datepart(year,getdate())),
	[pret] [decimal](10, 2) NOT NULL CHECK ([pret] > 0)
);

CREATE TABLE [dbo].[Autor_Carte](
	[AutorID] [int] NOT NULL FOREIGN KEY REFERENCES [dbo].[Autor] ([AutorID]),
	[CarteID] [int] NOT NULL FOREIGN KEY REFERENCES [dbo].[Carte] ([CarteID]),
	[procent_vanzari] [decimal](5, 2) NOT NULL CHECK ([procent_vanzari] >= 0 AND [procent_vanzari] <= 100),
	PRIMARY KEY ([AutorID], [CarteID])
);

CREATE TABLE [dbo].[Librarie_Carte](
	[CarteID] [int] NOT NULL FOREIGN KEY REFERENCES [dbo].[Carte] ([CarteID]),
	[LibrarieID] [int] NOT NULL FOREIGN KEY REFERENCES [dbo].[Librarie] ([LibrarieID]),
	[pret_librarie] [decimal](10, 2) NOT NULL CHECK ([pret_librarie] > 0),
	PRIMARY KEY ([CarteID], [LibrarieID])
);

CREATE TABLE [dbo].[Users](
	[ID] [int] IDENTITY(1,1) NOT NULL PRIMARY KEY,
	[Username] [nvarchar](50) NOT NULL UNIQUE,
	[Password] [nvarchar](50) NOT NULL
);
GO

-- Inserare Date
SET IDENTITY_INSERT [dbo].[Autor] ON;
INSERT [dbo].[Autor] ([AutorID], [nume], [prenume], [nationalitate], [data_nasterii]) VALUES 
(1, 'Eminescu', 'Mihai', 'Romana', '1850-01-15'),
(2, 'Rebreanu', 'Liviu', 'Romana', '1885-11-27'),
(3, 'Creanga', 'Ion', 'Romana', '1837-03-01'),
(4, 'Preda', 'Marin', 'Romana', '1922-08-05'),
(5, 'Blaga', 'Lucian', 'Romana', '1895-05-09');
SET IDENTITY_INSERT [dbo].[Autor] OFF;

SET IDENTITY_INSERT [dbo].[Categorie] ON;
INSERT [dbo].[Categorie] ([CategorieID], [denumire], [descriere]) VALUES 
(1, 'Poezie', 'Volume de poezii clasice sau moderne'),
(2, 'Roman', 'Creatii epice din literatura romana si universala'),
(3, 'Nuvela', 'Nuvele scurte cu tematici diverse'),
(4, 'Filosofie', 'Lucrari filosofice romanesti si internationale'),
(5, 'Povesti', 'Povesti si basme pentru toate varstele');
SET IDENTITY_INSERT [dbo].[Categorie] OFF;

SET IDENTITY_INSERT [dbo].[Editura] ON;
INSERT [dbo].[Editura] ([EdituraID], [nume], [adresa], [telefon], [email]) VALUES 
(1, 'Litera', 'Str. Independentei 10, Bucuresti', '0734000001', 'contact@litera.ro'),
(2, 'Polirom', 'Str. Universitatii 22, Iasi', '0734000002', 'info@polirom.ro'),
(3, 'Humanitas', 'Bd. Magheru 15, Bucuresti', '0734000003', 'office@humanitas.ro'),
(4, 'Nemira', 'Str. Academiei 5, Bucuresti', '0734000004', 'editura@nemira.ro'),
(5, 'Curtea Veche', 'Str. Paris 3, Bucuresti', '0734000005', 'contact@curteaveche.ro');
SET IDENTITY_INSERT [dbo].[Editura] OFF;

SET IDENTITY_INSERT [dbo].[Carte] ON;
INSERT [dbo].[Carte] ([CarteID], [EdituraID], [CategorieID], [titlu], [an_aparitie], [pret]) VALUES 
(1, 1, 1, 'Poesii', 1883, 39.99),
(2, 2, 2, 'Ion', 1920, 49.50),
(3, 3, 5, 'Amintiri din copilarie', 1892, 29.90),
(4, 4, 2, 'Morometii', 1955, 44.00),
(5, 5, 4, 'Trilogia cunoasterii', 1940, 55.75);
SET IDENTITY_INSERT [dbo].[Carte] OFF;

INSERT [dbo].[Autor_Carte] ([AutorID], [CarteID], [procent_vanzari]) VALUES 
(1, 1, 40.00), (2, 2, 35.50), (3, 3, 50.00), (4, 4, 45.00), (5, 5, 30.00);

SET IDENTITY_INSERT [dbo].[Librarie] ON;
INSERT [dbo].[Librarie] ([LibrarieID], [nume], [oras], [adresa]) VALUES 
(1, 'Carturesti', 'Bucuresti', 'Str. Lipscani 20'),
(2, 'Libris', 'Brasov', 'Str. Muresenilor 14'),
(3, 'Diverta', 'Cluj-Napoca', 'Str. Eroilor 3'),
(4, 'Alexandria', 'Iasi', 'Bd. Stefan cel Mare 15'),
(5, 'BookZone', 'Timisoara', 'Str. Alba Iulia 4');
SET IDENTITY_INSERT [dbo].[Librarie] OFF;

INSERT [dbo].[Librarie_Carte] ([CarteID], [LibrarieID], [pret_librarie]) VALUES 
(1, 1, 42.00), (2, 2, 50.00), (3, 3, 31.00), (4, 4, 46.00), (5, 5, 58.00);

SET IDENTITY_INSERT [dbo].[Users] ON;
INSERT [dbo].[Users] ([ID], [Username], [Password]) VALUES 
(1, 'user1', '1234'), (2, 'admin', 'admin123'), (3, 'editor', 'editor123');
SET IDENTITY_INSERT [dbo].[Users] OFF;
GO