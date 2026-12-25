







BOOKWORM
Diseño y planificación de una biblioteca digital compartida
Proyecto 2 · Fase 1

Universitat Autònoma de Barcelona
Asignatura: Programación de Aplicaciones en Tecnología Web
Grado y curso: Comunicación Interactiva · Curso 2026-27
Alumnas: Jian Yang y Daniela Franco
Profesores: Ramon Voces Merayo y Ana Calderón
Fecha: 16 de noviembre de 2026











Índice
1. Descripción del proyecto	3
1.1. Nombre de la aplicación	3
1.2. Problema o necesidad que resuelve	3
1.3. Público objetivo	4
2. Alcance del proyecto	4
2.1. Objetivos	4
2.2. Requisitos de la aplicación.	4
2.2.1. Requisitos funcionales	4
2.2.2. Requisitos no funcionales	5
3. Diseño de la base de datos	6
3.1. Diagrama Entidad-Relación	6
3.2. Restricciones	6
4. Implementación	7
4.1. Arquitectura del software	7
4.2. Arquitectura del hardware	9
4.3. Seguridad	10
4.4. Tecnologías	10
5. Prototipado	11
5.1. Definición de Persona	11
5.2. Escenarios	11
5.3. Prototipos (lo-fi o hi-fi)	12
6. Gestión del proyecto	15
6.1. Planificación temporal.	15
6.2. Asignación de tareas	15













Estudios
Grado en Comunicación Interactiva
Asignatura
Programación de Aplicaciones en Tecnología Web
Proyecto 2 – Fase I
Análisis, diseño y prototipado de una aplicación web


Autoevaluación (grupal)
A
B
C
D
E
Descripción del proyecto
X








Alcance y requisitos










Diseño de la base de datos (BBDD)


X






Arquitectura y tecnologías
X








Prototipado
X








Gestión del proyecto
X










Daniela Franco
A
B
C
D
E
Esfuerzo
X








Satisfacción
X








Aprendizaje
X










Comentarios (opcional)
El proyecto ha supuesto un esfuerzo constante de planificación, coordinación y desarrollo. Estoy satisfecha con el resultado obtenido, ya que hemos conseguido transformar una idea inicial en una propuesta estructurada y funcional. Además, el proceso me ha permitido ampliar mis conocimientos sobre diseño de bases de datos, arquitectura web y prototipado, así como mejorar mis habilidades de trabajo en equipo.


Jian Yang
A
B
C
D
E
Esfuerzo
X








Satisfacción
X








Aprendizaje
X










Comentarios (opcional)
Estoy satisfecho con el trabajo realizado y con el resultado conseguido. También he podido adquirir nuevos conocimientos técnicos y mejorar mi comprensión del proceso de desarrollo de una aplicación web. Sobre todo, compartir y gestionar los prototipos en equipo con mi compañera.


Cristina Pérez
A
B
C
D
E
Esfuerzo
X
X






Satisfacción
X
X






Aprendizaje
XX










Comentarios (opcional)
La aplicación de la metodología Scrum ha sido fundamental para organizar el trabajo y mantener una buena coordinación durante el proyecto. La planificación de las tareas, el seguimiento del progreso y la distribución de responsabilidades han facilitado el trabajo en equipo y la resolución de dificultades. Esta experiencia me ha permitido comprender mejor la importancia de las metodologías ágiles y mejorar mis habilidades de organización y colaboración.






















1. Descripción del proyecto
1.1. Nombre de la aplicación
El nombre Bookworm significa literalmente «gusano de libros» en inglés y se utiliza para describir a una persona apasionada por la lectura, que disfruta leyendo y descubriendo nuevos libros.

Hemos elegido este nombre porque representa el espíritu de nuestra aplicación: crear un espacio para los amantes de la lectura, donde puedan descubrir nuevas historias, compartir libros con otros usuarios y construir su propia biblioteca personal. Además, es un nombre corto, fácil de recordar y transmite una identidad cercana, juvenil y relacionada directamente con el mundo de los libros.

1.2. Problema o necesidad que resuelve
Nuestro proyecto nace de la necesidad de acercar la lectura a un público joven mediante una biblioteca digital de nicho, interactiva y visualmente atractiva.

Queremos ofrecer una alternativa a las plataformas de lectura tradicionales, creando un espacio digital intuitivo, accesible y sin complicaciones que invite a descubrir, organizar y disfrutar de la literatura.

Al mismo tiempo, buscamos conservar el encanto de la experiencia de una biblioteca física, la sensación de explorar libros, descubrir nuevas lecturas y construir una colección personal. Todo ello aprovechando las ventajas del entorno digital, como la interactividad, la organización de contenidos y la facilidad de acceso.

1.3. Público objetivo
Nuestra aplicación está dirigida principalmente a jóvenes de entre 16 y 35 años que tienen interés por la lectura o desean incorporarla a su rutina, pero que buscan una experiencia más dinámica, visual y adaptada a sus hábitos digitales.

También se dirige a lectores habituales que quieran organizar sus libros, descubrir nuevas lecturas y disponer de un espacio personal donde gestionar su actividad literaria.

2. Alcance del proyecto 
2.1. Objetivos
El objetivo principal del proyecto es desarrollar una plataforma web de biblioteca compartida que permita a diferentes usuarios poner sus libros y documentos a disposición de otras personas, facilitando así el intercambio de recursos y fomentando la reutilización y el acceso compartido a la cultura y al conocimiento.

La plataforma permitirá gestionar los usuarios, los documentos disponibles y los préstamos realizados entre ellos, ofreciendo una forma sencilla y organizada de compartir materiales.

2.2. Requisitos de la aplicación.
2.2.1. Requisitos funcionales
Todo lo que el usuario puede hacer en nuestra plataforma:
Registro: La aplicación permitirá crear una cuenta mediante un formulario de registro.
Inicio de sesión: Los usuarios podrán consultar y modificar sus datos personales.
Gestión del perfil:
Publicación de documentos: Los usuarios podrán añadir libros y otros documentos al catálogo, indicando su título, autor, descripción y categoría.
Consulta del catálogo: Los usuarios podrán visualizar los documentos registrados en la plataforma y consultar su disponibilidad.
Búsqueda de documentos: Se podrán buscar documentos por título, autor o categoría.
Modificación de documentos: los propietarios podrán modificar la información de los documentos que hayan publicado.
Eliminación de documentos: los propietarios podrán retirar sus documentos de la plataforma, siempre que no tengan préstamos activos.
Solicitud de préstamos: los usuarios podrán solicitar documentos disponibles que pertenezcan a otros usuarios.
Gestión de préstamos: la aplicación registrará los préstamos y permitirá consultar su estado.
Devolución de documentos: se podrá registrar la devolución de un documento prestado.
Historial de préstamos: los usuarios podrán consultar sus préstamos anteriores y actuales, tanto como propietarios como prestatarios.
Consulta de información relacionada: se podrá consultar quién es el propietario de cada documento y qué usuario lo tiene prestado.

2.2.2. Requisitos no funcionales
Funcionamiento de los usuarios en la plataforma.
Usabilidad: la interfaz deberá ser intuitiva y sencilla, permitiendo realizar las operaciones principales sin necesidad de conocimientos técnicos.
Accesibilidad: la aplicación deberá tener en cuenta las necesidades de diferentes usuarios, utilizando una estructura clara, textos legibles y elementos accesibles.
Diseño responsive: la plataforma deberá adaptarse correctamente a diferentes tamaños de pantalla, como ordenadores, tabletas y teléfonos móviles.
Seguridad: las contraseñas deberán almacenarse mediante funciones de hash seguras. Además, se controlará el acceso a las funcionalidades según el usuario autenticado.
Privacidad: los datos personales de los usuarios no deberán mostrarse públicamente sin necesidad y se evitará almacenar información personal innecesaria.
Integridad de los datos: la base de datos deberá mantener la coherencia entre usuarios, documentos y préstamos, evitando registros duplicados o relaciones incorrectas.
Rendimiento: las consultas y operaciones habituales deberán ejecutarse en un tiempo razonable.
Mantenibilidad: el código deberá estar organizado y separado por capas para facilitar futuras modificaciones y ampliaciones.
Compatibilidad: la aplicación deberá funcionar correctamente en los navegadores web actuales.

3. Diseño de la base de datos 
3.1. Diagrama Entidad-Relación
Figura1
Diagrama ER de BookWorm

Nota. Elaboración propia 
Un usuario puede poseer varios ejemplares, pero cada ejemplar pertenece a un único propietario (1).
Un usuario puede solicitar varios préstamos, pero cada préstamo corresponde a un único prestatario (1).
Un documento puede tener varios ejemplares registrados, pero cada ejemplar corresponde a un único documento (1).
Una categoría puede clasificar varios documentos, pero cada documento pertenece a una categoría (1).
Un ejemplar puede aparecer en diferentes registros de préstamos a lo largo del tiempo, pero cada préstamo corresponde a un único ejemplar (1).

3.2. Restricciones
Restricciones de usuarios:
El identificador de usuario será único y autoincremental.
El correo electrónico será obligatorio y no podrá estar duplicado.
Los campos obligatorios no podrán contener valores nulos.

Restricciones de documentos y categorías:
Cada documento deberá tener un título y un tipo de documento.
Cada documento deberá estar asociado a una categoría existente.
No se permitirá registrar ejemplares asociados a documentos inexistentes.
Las categorías deberán tener un nombre obligatorio.

Restricciones de ejemplares:
Cada ejemplar deberá estar asociado a un documento y a un usuario propietario existentes.
El estado de un ejemplar solo podrá tomar valores previamente definidos, como «Disponible», «Prestado» o «Retirado».
Un ejemplar retirado no podrá recibir nuevas solicitudes de préstamo.

Restricciones de préstamos:
Cada préstamo deberá estar asociado a un ejemplar y a un usuario prestatario existentes.
Un ejemplar no podrá tener más de un préstamo activo simultáneamente.
La fecha límite de devolución deberá ser posterior a la fecha de inicio del préstamo.

4. Implementación 
4.1. Arquitectura del software 
Arquitectura de 3 capas
1. Capa de presentación 
Es la parte de la aplicación con la que interactúan los usuarios. Se desarrollará mediante HTML5, CSS3 y JavaScript, utilizando Bootstrap para facilitar la creación de una interfaz responsive y adaptable a diferentes dispositivos.

Esta capa permitirá realizar las principales operaciones de la plataforma, como:
Registrarse e iniciar sesión.
Consultar y buscar documentos por título, autor o categoría.
Visualizar la información y disponibilidad de los ejemplares.
Publicar, modificar y eliminar documentos propios.
Solicitar préstamos y consultar su estado.
Consultar el perfil personal y el historial de préstamos.

La comunicación con el servidor se realizará mediante peticiones HTTP a la API REST, utilizando JSON para intercambiar información.

2. Capa de lógica de negocio
Esta capa se desarrollará con PHP y será responsable de procesar las solicitudes recibidas desde la interfaz y aplicar las reglas de funcionamiento de aplicación.

Sus principales responsabilidades serán:
Validar los datos recibidos desde los formularios.
Gestionar el registro, inicio de sesión y control de acceso de los usuarios.
Comprobar que los usuarios solo puedan modificar o eliminar sus propios ejemplares.
Verificar que un usuario no pueda solicitar sus propios ejemplares.
Gestionar los estados de las solicitudes y las devoluciones.
Comunicarse con la base de datos mediante la API REST de Supabase.

3. Capa de acceso a datos
Se utilizará Supabase como servicio de base de datos para almacenar y gestionar la información de la aplicación.

La base de datos estará organizada en cinco tablas principales:
Usuarios: información y credenciales de los usuarios.
Documentos: información bibliográfica, como título, autor, descripción y categoría.
Categorías: clasificación de los documentos.
Ejemplares: copias de los documentos y sus respectivos propietarios.
Préstamos: solicitudes, estados y fechas de los préstamos.

Las relaciones entre las tablas se gestionarán mediante claves primarias y claves foráneas, garantizando la integridad y coherencia de los datos.

REST API
Para facilitar la comunicación entre las diferentes capas de esta aplicación, utilizaremos una API REST desarrollada con PHP. Esta API permitirá que la interfaz web envíe solicitudes al servidor y reciba respuestas para consultar y gestionar la información de la biblioteca.

La comunicación se realizará mediante el protocolo HTTP, utilizando los métodos GET, POST, PATCH y DELETE, según la operación que se quiera realizar. Los datos se intercambiarán principalmente en formato JSON. 

Los principales métodos utilizados serán:
GET: consultar información, como el catálogo de documentos, los ejemplares disponibles o el historial de préstamos.
POST: crear nuevos registros, como usuarios, documentos o solicitudes de préstamo.
PATCH: modificar información existente, como los datos de un documento o el estado de un préstamo.
DELETE: eliminar registros permitidos, como un ejemplar propio que no tenga préstamos activos.

Cuando un usuario realice una operación, JavaScript enviará una petición a la API desarrollada en PHP. El servidor comprobará los datos, la identidad del usuario y los permisos necesarios antes de acceder a Supabase. Finalmente, devolverá una respuesta en formato JSON indicando el resultado de la operación o el error correspondiente.

4.2. Arquitectura del hardware 
La arquitectura del proyecto de biblioteca estará basada en un modelo cliente-servidor, en el que los usuarios accederán a la aplicación web desde sus dispositivos mediante un navegador, mientras que el procesamiento de las solicitudes y la gestión de los datos se realizarán en servidores externos.

Para el alojamiento de la aplicación se utilizará InfinityFree, un servicio de hosting compartido que permitirá publicar el proyecto en internet. Este entorno utiliza un servidor web compatible con Apache, encargado de gestionar las peticiones HTTP y ejecutar los archivos PHP que conforman el backend.

La gestión y el almacenamiento de los datos se realizarán mediante Supabase, una plataforma en la nube basada en PostgreSQL, que permitirá administrar la información de los usuarios, los libros y los préstamos. La comunicación entre los diferentes componentes podrá realizarse mediante una API REST, facilitando el intercambio de información entre el frontend, el backend y la base de datos.

Finalmente, se contempla el uso de Amazon Web Services (AWS) como infraestructura en la nube, con el objetivo de explorar alternativas de alojamiento y ampliar las posibilidades de despliegue y escalabilidad del proyecto.

4.3. Seguridad
La seguridad del proyecto de biblioteca se abordará mediante diferentes mecanismos destinados a proteger los datos de los usuarios, evitar accesos no autorizados y garantizar el correcto funcionamiento de la aplicación.

Para proteger la base de datos, se utilizarán consultas SQL parametrizadas, evitando posibles ataques de inyección SQL (SQL Injection). Las contraseñas de los usuarios se almacenarán mediante funciones de hashing, como password_hash() de PHP, evitando guardar las contraseñas en texto plano.

La autenticación se realizará mediante sesiones PHP, siguiendo el procedimiento trabajado en la Práctica 5. Esto permitirá gestionar el inicio y cierre de sesión, mantener la identificación del usuario y restringir el acceso a determinadas funcionalidades según su autenticación.

Además, se implementará la validación de formularios tanto en el frontend como en el backend, comprobando que los datos introducidos sean correctos antes de procesarlos. Para ello, se utilizarán expresiones regulares (REGEX) que permitirán validar campos como el correo electrónico, los nombres de usuario y otros datos. También se incorporarán controles para evitar el envío de campos vacíos, formatos incorrectos o información no válida.

4.4. Tecnologías
Para el desarrollo de nuestro proyecto, implementaremos tecnologias que hemos estado trabajando durante el semestre, que nos permitirán construir una aplicación web funcional, interactiva y adaptable a distintos dispositivos. 


En cuanto al frontend, se utilizarán HTML5 Y CSS3 para estructurar los contenidos y definir el diseño visual de la aplicación. También se empleará Bootstrap como framework de estilos para facilitar la creación de los distintos componentes y garantizar un diseño responsive.  

Para el backend, utilizaremos principalmente PHP para gestionar la lógica del servidor, las sesiones de usuario y las operaciones, también SQL para las consultas a las bases de datos y REST API para comunicar backend y frontend. Además, se contará con Supabase, una plataforma basada en PostgreSQL que permitirá gestionar la base de datos y facilitar el almacenamiento y la administración de la información de los usuarios y los libros.

Por último, se utilizará Visual Studio Code como entorno de desarrollo y GitHub para el control de versiones y la organización del código durante el desarrollo del proyecto.

5. Prototipado
5.1. Definición de Persona
Figura 2
Descripción de User Persona

Nota. Elaboración propia en Canva 

5.2. Escenarios
Figura 2
Escenario de navegación del User Persona

Nota. Elaboración propia en Canva




5.3. Prototipos (lo-fi o hi-fi)
Figura 3                                                         Figura 4
Página de inicio (Homepage)                        Inicio de sesión y registro (Log-in / Sign-in)
Nota. Elaboración propia en Figma






Figura 5.
Mis préstamos (My Loans)

Nota. Elaboración propia en Figma

Figura 6. 
Perfil de usuario (Profile)

Nota. Elaboración propia en Figma

Figura 7
Catálogo de libros (Book Catalogue)


Nota. Elaboración propia en Figma

6. Gestión del proyecto 
Para organizar el desarrollo de Bookworm, se utilizará una metodología ágil basada en SCRUM, que permitirá distribuir las tareas entre los integrantes del equipo, establecer objetivos a corto plazo y realizar un seguimiento continuo del progreso del proyecto.

Esta metodología facilitará la colaboración entre los tres integrantes y permitirá adaptar la planificación en caso de que surjan dificultades o cambios durante el desarrollo. Además, se trabajará mediante entregas incrementales, de manera que al finalizar cada sprint se obtenga una versión funcional o enseñable de una parte de la aplicación

6.1. Planificación temporal
El proyecto se organizará en diferentes etapas, siguiendo una planificación progresiva que abarcará desde la preparación inicial hasta las pruebas y la entrega final.

6.2. Asignación de tareas
Para distribuir el trabajo de forma organizada, se utilizará SCRUM como metodología de gestión. El proyecto se dividirá en diferentes sprints, entendidos como periodos de trabajo con objetivos concretos y resultados que puedan revisarse al finalizar cada uno.
Los tres integrantes participarán en el desarrollo y en la revisión de la aplicación, aunque cada uno tendrá unas responsabilidades principales.
Distribución de responsabilidades:
Cristina Pérez: coordinación y seguimiento del proyecto, diseño y gestión de la base de datos, definición de las relaciones entre tablas y colaboración en las pruebas y validaciones.
Daniela Franco: desarrollo de la interfaz de usuario mediante HTML, CSS, JavaScript y Bootstrap, implementación de los elementos visuales y adaptación responsive de la aplicación.
Jian Yang: desarrollo de la lógica de negocio y del backend mediante PHP, implementación de las operaciones de la API REST y conexión con Supabase.
Las tareas se revisarán conjuntamente para garantizar que todas las partes de la aplicación estén correctamente integradas.

Organización de los sprints:
Excel
Figura 8
Fase I: Análisis, diseño y prototipo

Nota. Elaboración propia en Excel






Figura 9
Fase 2: Desarrollo y despliegue

Nota. Elaboración propia en Excel
Al finalizar cada sprint se realizará una revisión del trabajo desarrollado para comprobar que se han cumplido los objetivos establecidos. También se identificarán posibles problemas y se decidirán las mejoras necesarias para el siguiente periodo.

De esta forma, el equipo podrá disponer de versiones enseñables durante todo el proceso, en lugar de esperar hasta el final para comprobar el funcionamiento de la aplicación.

Finalmente, aunque se seguirá una metodología ágil, se mantendrá una planificación general de las etapas del proyecto para controlar los plazos y asegurar que se cumplen los objetivos y la fecha de entrega establecidos.



