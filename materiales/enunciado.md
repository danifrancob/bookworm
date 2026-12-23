Estudis
Grau en Comunicació Interactiva
Assignatura
104740 – Programació d’Aplicacions en Tecnologia Web
Projecte 2
Fase II: Desenvolupament i publicació d'una aplicació web 


Resultados de aprendizaje
Presentar los trabajos de la asignatura dentro de los plazos previstos y mostrar la planificación individual o grupal aplicada.
Planificar y ejecutar trabajos académicos en el ámbito de la programación básica y avanzada.
Diseñar páginas web y sus aplicaciones teniendo en cuenta aspectos éticos de no discriminación y respeto a todos los colectivos.
Idear aplicaciones para páginas web.
Diseñar páginas web y aplicaciones funcionales desde el punto de vista tecnológico.
Proponer proyectos y acciones viables que potencien los beneficios sociales, económicos y medioambientales.
Proponer proyectos y acciones acordes con los principios de responsabilidad ética, respeto por los derechos humanos y fundamentales, la diversidad y los valores democráticos.
Proponer proyectos y acciones que incorporen la perspectiva de género.
Comunicar utilizando un lenguaje no sexista ni discriminatorio.
Analizar una situación e identificar sus puntos de mejora.
Temporización
17 horas lectivas.
Mínimo 8 horas de trabajo autónomo.
Modalidad de desarrollo
Trabajo grupal de 2 o 3 personas.
Entrega
Fecha límite: 21/12/2026
Campus Virtual:
Hoja de autoevaluación.
Código en formato ZIP.
Este documento con las respuestas a las preguntas formuladas.
GitHub:
- Código de la aplicación.
Criterios de evaluación
Cada criterio tiene un peso de 10 puntos.


Pes
A
B
C
D
E
Autenticació i autorització
10










Seguretat de les dades
10










Model de navegació (MPA/SPA)
10










Model de renderització (SSR/CSR)
10










Accés a persistència (DAO / API REST)
10










Accés a negoci (API REST)
10










Desplegament
10










Sistema de control de versions
10










Usabilitat 
10










Impressió general
10











Evaluación
Esta aplicación se puede desarrollar y desplegar de múltiples formas, desde las más tradicionales hasta las más innovadoras.
Por esta razón, la evaluación final no dependerá únicamente del correcto funcionamiento de lo solicitado, sino también de la manera en que se haya implementado y desplegado.
El punto de partida será una aplicación monolítica con arquitectura de tres capas y las siguientes características:
Método de autenticación mediante nombre de usuario y contraseña.
Autorización mediante codificación interna.
Validación de datos en la capa de presentación y en el cliente.
Protección contra inyecciones SQL y ataques XSS.
Saneamiento de datos en la capa de negocio.
Despliegue en un hosting compartido (como InfinityFree).
Modelo de navegación MPA.
Modelo de renderización SSR.
Acceso a los datos mediante el patrón de diseño DAO.
Usabilidad en el sentido más general del término (navegación, prevención de errores, feedback al usuario, etc.).
Uso de un sistema de control de versiones.
Aplicació monolítica amb arquitectura de 3 capes

MOLT IMPORTANT: En aquest cas, la puntuació màxima en aquest cas serà de 6,5 punts, seguint les següent valoracions:



Pes
Nota màxima
Autenticació i autorització
10
5
Seguretat de les dades
10
10
Model de navegació (MPA/SPA)
10
5
Model de renderització (SSR/CSR)
10
5
Accés a persistència (DAO / API REST)
10
5
Accés a negoci (API REST)
10
0
Desplegament
10
5
Sistema de control de versions
10
10
Usabilitat 
10
10
Impressió general
10
10


A partir de esta base se consideran ampliaciones cualquier cambio estructural o despliegue, evidentemente tendrán su impacto en la valoración final. 

A modo de ejemplo, se considera ampliación:
Model de navegació SPA.
Aplicació dèbilment acoblada:
Opció 1: La capa de persistència s’ubica a Supabase i es crida per API REST.
Opció 2: La capa de presentació crida la capa de negoci per API REST.
Opció 3: Opció 1 + Opció 2
Model d’autenticació federada amb OAuth.
Model d’autorització per RLS de Supabase.
Desplegament de l'aplicació en un servidor o plataforma al núvol (com AWS)


Objectiu global del projecte
L'objectiu d'aquest projecte és dissenyar, desenvolupar i documentar una aplicació web que resolgui una necessitat real o simulada mitjançant la gestió d'informació emmagatzemada en una base de dades relacional.
El projecte permetrà aplicar els coneixements adquirits durant el curs sobre desenvolupament web com ara disseny de bases de dades, programació orientada a objectes, patrons de disseny, validació i sanejament de dades, seguretat i altres complementaris que s’aniran proposant en format d’aula invertida.
Requisits obligatoris
L'aplicació web haurà de disposar d'una interfície web que permeti interactuar amb la base de dades i, com a mínim, haurà de tenir:
Una estructura de 3 capes.
Una interfície coherent, responsiva, accessible i fàcil d'utilitzar.
Una BBDD amb un mínim de 3 taules relacionades.
Una validació d’usuari.
Un llistat de registres.
Formularis per crear i modificar registres.
Una opció per eliminar registres.
Mecanismes per consultar informació relacionada entre diverses taules.
Missatges que informin de les operacions realitzades i dels errors produïts.
Com sempre, assegureu-vos de proposar una aplicació que s’ajusti a les vostres motivacions i capacitats: és millor una aplicació petita però funcional i robusta que no una gran aplicació que no funciona.
Temàtica
La temàtica és absolutament lliure però se us proposen, a mode d’exemple:
Gestió bàsica d'una biblioteca que sigui capaç de gestionar usuaris, documents i els préstecs.
Gestió bàsica d'un club esportiu que sigui capaç de gestionar socis, activitats i inscripcions.
Planificador de viatges que sigui capaç de gestionar usuaris, viatges i els llocs a visitar.
Lliuraments
El projecte es dividirà en dues fases i dos lliuraments obligatoris:
FASE I (20%): Anàlisi, disseny i prototipat. Aquesta fase servirà per conceptualitzar l’aplicació i validar el plantejament abans de completar el desenvolupament. 
FASE II (80%): Desenvolupament i desplegament. En aquesta fase es farà el desenvolupament i test de l’aplicació i el seu posterior desplegament final.


FASE 2: DESENVOLUPAMENT I DESPLEGAMENT (80%)

El objetivo de esta segunda fase consiste en desarrollar la aplicación conceptualizada en la Fase I, utilizando las técnicas y procedimientos más habituales y, finalmente, desplegarla en un servidor web de Internet.
1. Requisitos obligatorios
1.1 Aplicación web
La aplicación web deberá disponer de una interfaz web que permita interactuar con la base de datos y, como mínimo, deberá tener:
Una estructura de tres capas.
Una interfaz coherente, responsive, accesible y fácil de utilizar.
Una base de datos con un mínimo de tres tablas relacionadas.
Una validación de usuario.
Un listado de registros.
Formularios para crear y modificar registros.
Una opción para eliminar registros.
Mecanismos para consultar información relacionada entre varias tablas.
Mensajes que informen de las operaciones realizadas y de los errores producidos.
1.2 Base de datos
La aplicación deberá trabajar con una base de datos relacional que cumpla las siguientes condiciones:
Disponer de un mínimo de tres tablas propias relacionadas entre sí.
Definir correctamente las claves primarias y las claves foráneas.
Implementar consultas que permitan obtener información de más de una tabla.
Permitir las operaciones necesarias para gestionar los datos desde la aplicación.
Las relaciones entre tablas deberán responder a las necesidades del proyecto. No se considerará suficiente crear tres tablas sin una justificación funcional de sus relaciones.
1.3 Lógica de negocio
La aplicación deberá incorporar reglas de negocio coherentes con su finalidad.
Por ejemplo:
Impedir que se reserve una plaza cuando no hay disponibilidad.
Evitar que se preste un libro que ya está prestado.
Impedir que una tarea se asigne a un usuario inexistente.
Evitar que el stock de un producto llegue a ser negativo.
Las reglas deberán justificarse e implementarse en el lugar adecuado de la aplicación.
1.4 Seguridad de los datos
Se deberán tener en cuenta, como mínimo, los siguientes aspectos:
Implementar mecanismos de autenticación y autorización.
Validar que los datos cumplen las restricciones funcionales y de negocio, cuando corresponda, desde la capa de presentación, pasando por la capa de negocio y terminando en la capa de persistencia.
Gestionar adecuadamente los errores de conexión y de consulta.
Evitar que se muestren informaciones sensibles, tanto de carácter personal (por ejemplo, DNI) como técnico (por ejemplo, usuario y contraseña de la base de datos).
Utilizar consultas SQL parametrizadas o un mecanismo equivalente para evitar inyecciones SQL.
Evitar que los contenidos introducidos por los usuarios puedan ejecutar código no deseado en el navegador (XSS), cuando sea aplicable.

Les tecnologies seran les següents:
Costat client: HTML, CSS, Bootstrap i JavaScript 
Costat servidor: PHP o JavaScript
SGBD: MySQL o PostgreSQL.
2 Preguntes
Descripció de l’aplicació
URL
https://
URL GitHub
https://
Mètode autenticació
☐ Usuari / Contrasenya ☐ OAuth 
☐ Altre (especificar):
Mètode autorització
☐ Per codi  ☐ RLS 
☐ Altre (especificar):
Seguretat dades
☐ A capa presentació ☐ A capa de negoci ☐ A capa de persistència
Model navegació
☐ MPA ☐ SPA
Model renderització
☐ SSR ☐ CSR
Accés persistència
☐ DAO ☐ API REST
Accés a negoci
☐ API REST
Desplegament
☐ InfinityFree ☐ AWS 
☐ Altre (especificar):
Control de versions
☐ GitHub 
☐ Altre (especificar):
Usabilitat
☐Prevenció error ☐ Feedback usuari 
☐ Altre (especificar):



Mostra i explica la part del codi que consideris més determinant del model d’autenticació triat.
Mostra i explica la part del codi que consideris més determinant del model d’autorització triat.
Mostra i explica una part del codi on estiguis fent securització de dades especificant la capa on s’executa.
Mostra i explica una part del codi on es vegi que la teva aplicació és SPA o MPA.
Mostra i explica una part del codi on es vegi que la teva aplicació és SSR o CSR.
Mostra i explica una part del codi on es vegi la forma en què accedeixes a les dades.
3 Ampliaciones (si os gusta )
Anàlisis del código con PHPStan.
Pruebas unitarias con PHPUnit.
CI/CD con GitHub Actions.
REPARTICION DE TAREAS:
https://chatgpt.com/share/6b0d9620-b274-83eb-9570-1726a5ff77c1
-Cristina: SUPABASE (base de datos y coordinación)

Tabla usuarios: https://icgqpkkkxzigmqzqcfks.supabase.co/rest/v1/usuarios
Tabla categorias: https://icgqpkkkxzigmqzqcfks.supabase.co/rest/v1/categorias
Tabla documentos: https://icgqpkkkxzigmqzqcfks.supabase.co/rest/v1/documentos
Tabla ejemplares: https://icgqpkkkxzigmqzqcfks.supabase.co/rest/v1/ejemplares 
Tabla prestamos: https://icgqpkkkxzigmqzqcfks.supabase.co/rest/v1/prestamos

Publishable key
sb_publishable_yo-E4R_Qv18rNr28hJWmCQ_9DI0R8Yn

Secret keys
sb_secret_n9XZ0h1wKn8Et7Kn_J8xzQ_RDHoQbHM
 → INVESTIGAR LO DE APACHE XAMPP COMO SE PODRÍA INCORPORAR AL PROYECTO 
entorno virtual xamp
- Daniela: presentación, negocio, persistencia 
-Jian: persistencia, presentación y API REST


