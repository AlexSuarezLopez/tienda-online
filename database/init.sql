-- SELECT 'CREATE DATABASE mi_tienda'
--    WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = 'tienda');

\connect tienda;


DROP TABLE IF EXISTS "user_roles";
DROP TABLE IF EXISTS "productos";
DROP TABLE IF EXISTS "usuarios";
DROP TABLE IF EXISTS "categorias";
DROP SEQUENCE IF EXISTS productos_id_seq;
DROP SEQUENCE IF EXISTS usuarios_id_seq;


-- Cuidado con las secuencias, si se borran se pierde el autoincremento, ponemos el start a 6 para que empiece en 6
CREATE SEQUENCE productos_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 START 6 CACHE 1;





CREATE TABLE "public"."categorias"
(
    "id"         uuid                                NOT NULL,
    "nombre"     character varying(255)              NOT NULL,
    CONSTRAINT "categorias_nombre_key" UNIQUE ("nombre"),
    CONSTRAINT "categorias_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "categorias" ("id", "nombre")

VALUES ('d69cf3db-b77d-4181-b3cd-5ca8107fb6a9', 'DADOS'),
       ('6dbcbf5e-8e1c-47cc-8578-7b0a33ebc154', 'MINIATURAS'),
       ('9def16db-362b-44c4-9fc9-77117758b5b0', 'MAPAS'),
       ('8c5c06ba-49d6-46b6-85cc-8246c0f362bc', 'MARCADORES'),
       ('bb51d00d-13fb-4b09-acc9-948185636f79', 'OTROS');






CREATE TABLE "public"."productos"
(
    "precio"       double precision DEFAULT 0.0,
    "id"           bigint           DEFAULT nextval('productos_id_seq') NOT NULL,
    "categoria_id" uuid,
    "uuid"         uuid                                                 NOT NULL,
    "descripcion"  character varying(255),
    "imagen"       text             DEFAULT 'https://via.placeholder.com/150',
    "nombre"       character varying(255)                       NOT NULL,
    CONSTRAINT "productos_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "productos_uuid_key" UNIQUE ("uuid")
) WITH (oids = false);

INSERT INTO "productos" ("precio", "id", "categoria_id", "uuid", "descripcion", "imagen", "nombre")

VALUES (10.99, 1, 'd69cf3db-b77d-4181-b3cd-5ca8107fb6a9', '19135792-b778-441f-871e-d6e6096e0ddc', 'Descripción-1', 'https://via.placeholder.com/150', 'Producto-1'),
       (19.99, 2, '6dbcbf5e-8e1c-47cc-8578-7b0a33ebc154', '662ed342-de99-45c6-8463-446989aab9c8', 'Descripción-2', 'https://via.placeholder.com/150', 'Producto-2'),
       (15.99, 3, 'd69cf3db-b77d-4181-b3cd-5ca8107fb6a9', 'b79182ad-91c3-46e8-90b9-268164596a72', 'Descripción-3', 'https://via.placeholder.com/150', 'Producto-3'),
       (25.99, 4, '6dbcbf5e-8e1c-47cc-8578-7b0a33ebc154', '4fa72b3f-dca2-4fd8-b803-dffacf148c10', 'Descripción-4', 'https://via.placeholder.com/150', 'Producto-4'),
       (12.99, 5, '6dbcbf5e-8e1c-47cc-8578-7b0a33ebc154', '1e2584d8-db52-45da-b2d6-4203637ea78e', 'Descripción-5', 'https://via.placeholder.com/150', 'Producto-5');






CREATE SEQUENCE usuarios_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 START 5 CACHE 1;

CREATE TABLE "public"."usuarios"
(
    "id"         bigint    DEFAULT nextval('usuarios_id_seq') NOT NULL,
    "email"      character varying(255)                       NOT NULL,
    "password"   character varying(255)                       NOT NULL,
    "username"   character varying(255)                       NOT NULL,
    CONSTRAINT "usuarios_email_key" UNIQUE ("email"),
    CONSTRAINT "usuarios_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "usuarios_username_key" UNIQUE ("username")
) WITH (oids = false);

-- Contraseña: admin Admin1
-- Contraseña: user User1
-- Contraseña: test Test1
-- Contraseña: otro Otro1


INSERT INTO "usuarios" ("id", "email", "password", "username")

VALUES (1, 'admin@prueba.net', '$2a$10$vPaqZvZkz6jhb7U7k/V/v.5vprfNdOnh4sxi/qpPRkYTzPmFlI9p2', 'admin'),
       (2, 'user@prueba.net', '$2a$12$RUq2ScW1Kiizu5K4gKoK4OTz80.DWaruhdyfi2lZCB.KeuXTBh0S.', 'user'),
       (3, 'test@prueba.net', '$2a$10$Pd1yyq2NowcsDf4Cpf/ZXObYFkcycswqHAqBndE1wWJvYwRxlb.Pu', 'test'),
       (4, 'otro@prueba.net', '$2a$12$3Q4.UZbvBMBEvIwwjGEjae/zrIr6S50NusUlBcCNmBd2382eyU0bS', 'otro');





CREATE TABLE "public"."user_roles"
(
    "user_id" bigint NOT NULL,
    "roles"   character varying(255),
    CONSTRAINT "user_roles_pkey" PRIMARY KEY ("user_id")
) WITH (oids = false);

INSERT INTO "user_roles" ("user_id", "roles")
VALUES (1, 'ADMIN'),
       (2, 'USER'),
       (3, 'USER'),
       (4, 'USER');





ALTER TABLE ONLY "public"."productos"
    ADD CONSTRAINT "fk2fwq10nwymfv7fumctxt9vpgb" FOREIGN KEY (categoria_id) REFERENCES categorias (id) NOT DEFERRABLE;

ALTER TABLE ONLY "public"."user_roles"
    ADD CONSTRAINT "fk2chxp26bnpqjibydrikgq4t9e" FOREIGN KEY (user_id) REFERENCES usuarios (id) NOT DEFERRABLE;