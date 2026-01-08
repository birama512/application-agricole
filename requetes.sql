CREATE TABLE Produit(
    id_produit INT Primary KEY,
    nom_produit VARCHAR(25) NOT NULL,
    description_produit VARCHAR(100)
);


CREATE TABLE Variete(
    id_variete INT Primary KEY,
    nom_variete VARCHAR(25) NOT NULL,
    caracteristique VARCHAR(255),
    id_produit INT NOT NULL,
    FOREIGN KEY (id_produit) REFERENCES Produit(id_produit) ON DELETE CASCADE
);


CREATE TABLE Recolte(
    id_recolte INT Primary KEY,
    quantite_recolte_kg INT CHECK (quantite_recolte_kg>=0),
    date_recolte DATE NOT NULL,
    id_variete INT NOT NULL,
    FOREIGN KEY (id_variete) REFERENCES Variete(id_variete) ON DELETE CASCADE
);


CREATE TABLE Vente(
    id_Vente INT Primary KEY,
    date_vente DATE NOT NULL,
    quantite_vendue_kg INT CHECK (quantite_vendue_kg>0),
    id_stock INT NOT NULL,
    FOREIGN KEY (id_stock) REFERENCES Stock(id_stock) ON DELETE CASCADE
);


CREATE TABLE Prix_Marche(
    id_prix INT Primary KEY,
    prix_kg FLOAT CHECK (prix_kg>0),
    date_application DATE NOT NULL,
    nom_marche VARCHAR(25),
    id_variete INT NOT NULL,
    UNIQUE(id_variete,date_application),
    FOREIGN KEY (id_variete) REFERENCES Variete(id_variete) ON DELETE CASCADE
);


CREATE TABLE Perte(
    id_perte INT Primary KEY,
    quantite_perdue_kg INT CHECK (quantite_perdue_kg>0),
    date_perte DATE NOT NULL,
    cause TEXT,
    id_stock INT NOT NULL,
    FOREIGN KEY (id_stock) REFERENCES Stock(id_stock) ON DELETE CASCADE
);


CREATE TABLE Stock(
    id_stock INT PRIMARY KEY,
    quantite_disponible_kg INT CHECK (quantite_disponible_kg>=0),
    id_recolte INT UNIQUE,
    FOREIGN KEY (id_recolte) REFERENCES Recolte(id_recolte) ON DELETE CASCADE
);



/*sequence + trigger de produit*/
CREATE SEQUENCE produit_seq START WITH 1 INCREMENT BY 1;
CREATE TRIGGER  produit_trig before INSERT ON produit for each row
begin
    :New.id_produit:= produit_seq.NEXTVAL;
end;

/*sequence + trigger de variete*/
CREATE SEQUENCE variete_seq START WITH 1 INCREMENT BY 1;
CREATE TRIGGER  variete_trig before INSERT ON variete for each row
begin
    :New.id_variete:= variete_seq.NEXTVAL;
end;


/*sequence + trigger de recolte*/
CREATE SEQUENCE recolte_seq START WITH 1 INCREMENT BY 1;
CREATE TRIGGER  recolte_trig before INSERT ON recolte for each row
begin
    :New.id_recolte:= recolte_seq.NEXTVAL;
end;


/*sequence + trigger de vente*/
CREATE SEQUENCE vente_seq START WITH 1 INCREMENT BY 1;
CREATE TRIGGER  vente_trig before INSERT ON vente for each row
begin
    :New.id_vente:= vente_seq.NEXTVAL;
end;


/*sequence + trigger de prix_marche*/
CREATE SEQUENCE prix_seq START WITH 1 INCREMENT BY 1;
CREATE TRIGGER  prix_trig before INSERT ON prix_marche for each row
begin
    :New.id_prix:= prix_seq.NEXTVAL;
end;


/*sequence + trigger de perte*/
CREATE SEQUENCE perte_seq START WITH 1 INCREMENT BY 1;
CREATE TRIGGER  perte_trig before INSERT ON perte for each row
begin
    :New.id_perte:= perte_seq.NEXTVAL;
end;


/*sequence + trigger de stock*/
CREATE SEQUENCE stock_seq START WITH 1 INCREMENT BY 1;
CREATE TRIGGER  stock_trig after INSERT ON recolte for each row
begin
    insert into stock(id_stock,quantite_disponible_kg,id_recolte) VALUES(stock_seq.NEXTVAL,:New.quantite_recolte_kg,:New.id_recolte);
end;

/*trigger decrementation stock apres une perte*/
CREATE TRIGGER stock_perte_trig after insert on perte for each row 
BEGIN
    UPDATE stock SET quantite_disponible_kg=quantite_disponible_kg- :New.quantite_perdue_kg where id_stock= :New.id_stock;
END;

/*trigger decrementation stock apres une vente*/
CREATE TRIGGER stock_vente_trig after insert on vente for each row 
BEGIN
    UPDATE stock SET quantite_disponible_kg=quantite_disponible_kg- :New.quantite_vendue_kg where id_stock= :New.id_stock;
END;

/*trigger incrémentation stock apres annulation vente*/
CREATE TRIGGER annulation_vente_trig after delete on vente for each row
BEGIN
    UPDATE stock set quantite_disponible_kg=quantite_disponible_kg+ :Old.quantite_vendue_kg where id_stock= :Old.id_stock;
END;

/* fonction qui permet de calculer le stock global de chaque produit*/
CREATE FUNCTION stock_par_produit(id_produit IN integer) RETURN integer
IS
p integer;
BEGIN
    select sum(quantite_disponible_kg) into p from stock s
    inner join recolte r on r.id_recolte=s.id_recolte
    inner join variete v on r.id_variete=v.id_variete
    where id_produit=v.id_produit;
    RETURN NVL(p,0);
END;



/* fonction qui permet de calculer le stock disponible de chaque variete*/
CREATE FUNCTION stock_par_variete(m IN integer) RETURN integer
IS
v integer;
BEGIN
    select sum(quantite_disponible_kg) into v from stock s
    inner join recolte r on r.id_recolte=s.id_recolte
    where m=r.id_variete;
    RETURN NVL(v,0);
END;

/*fonction qui permet de calculer le stock de  chaque recolte*/
CREATE FUNCTION stock_par_recolte(r IN integer) RETURN integer
IS
v integer;
BEGIN
    select sum(quantite_disponible_kg) into v from stock s
    where r=s.id_recolte;
    RETURN NVL(v,0);
END;


/*fonction qui calcul le montant total d'une vente*/
CREATE FUNCTION montant_vente(mv IN INTEGER) RETURN FLOAT
IS
k FLOAT;
BEGIN
    select v.quantite_vendue_kg * p.prix_kg into k from vente v inner join stock s on s.id_stock=v.id_stock 
    inner join recolte r on r.id_recolte=s.id_recolte inner join variete var on var.id_variete=r.id_variete
    inner join prix_marche p on p.id_variete=var.id_variete where mv= v.id_vente
    AND p.date_application=(select max(pm.date_application) from prix_marche pm where pm.id_variete=var.id_variete 
    and pm.date_application <= v.date_vente);
    RETURN k;
END;


/*fonction qui calcul le montant estimé d'une perte*/
CREATE FUNCTION montant_perte(mp IN INTEGER) RETURN FLOAT
IS
k FLOAT;
BEGIN
    select per.quantite_perdue_kg * p.prix_kg into k from perte per inner join stock s on s.id_stock=per.id_stock 
    inner join recolte r on r.id_recolte=s.id_recolte inner join variete var on var.id_variete=r.id_variete
    inner join prix_marche p on p.id_variete=var.id_variete where mp= per.id_perte
    AND p.date_application=(select max(pm.date_application) from prix_marche pm where pm.id_variete=var.id_variete 
    and pm.date_application <= per.date_perte);
    RETURN k;
    EXCEPTION
    WHEN NO_DATA_FOUND THEN
        RETURN 0;
END;



/*trigger qui permet d'annuler l'enregistrement d'une vente si le stock est insuffisaant*/

CREATE TRIGGER annuler_enregistrement BEFORE INSERT ON vente for each ROW
DECLARE
stock_dispo integer;
BEGIN
    select quantite_disponible_kg into stock_dispo from stock where id_stock= :New.id_stock;
    if stock_dispo< :New.quantite_vendue_kg then
        RAISE_APPLICATION_ERROR(-20100,'Stock insuffisant pour cette vente');
    end if;
END;

/*vue qui affiche le chiffre d'affaire*/
create view chiffre_affaire as select sum(montant_vente(id_vente)) as total from vente;

/*vue qui affiche la perte total*/
create view perte_total as select sum(montant_perte(id_perte)) as per from perte;

/*vue qui affiche le stock global*/
create view stock_global as select sum(stock_par_produit(id_produit)) as s from produit;