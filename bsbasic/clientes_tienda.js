var dataSet = [
['lmalmyvar','Almacen y Variedades Luz Marina','luzmarinalmva@gmail.com','CaroGavy12','1','4R322Y4848','0','1'],
['compulg','Compu LG','compulgh@gmail.com','Xsq02a9446','1','QIX82521U2','0','1'],
['style','Tienda virtual Mega Style','nilsonsantillana27@hotmail.com','Style12345','1','FJPJ1OO288','0','0'],
['basecelu','Artes Luz Dary','luzdarycepeda@yahoo.com','LuzDary123','1','1C633P431G','0','0'],
['tresan','Comerc. Tresan','gerenciatresan@hotmail.com','Tresan2011','1','F28YD5W2Q9','0','0'],
['ropacolo','Boutique Taty','ruizfreddyeduardo5@gmail.com','matias55++F','1','7U164P968U','0','0'],
['deleo','Tortillas de Leo','leonorlopezp@hotmail.com','Fatima2021','1','XE2YG6G8UY','0','0'],
['construar','Santiago','santiagoruiz524@hotmail.con','2345723wW','1','K8OCA44FF7','0','0'],
['beautyspa','Beauty SPA by Erika Sanchez','sebastia.vallejo.ayala25@gmail.com','sebastianYjj123','1','1W493I6NTP','0','0'],
['grupoarte','Grupo Arte Cali','admin@grupoartecali.com.co','Jsvk-1234','1','22266641U4','0','0'],
['arteseni','Artes Eni','amontoyat1903@gmail.com','1903Amte','1','8TBFV82844','0','0'],
];

new DataTable('#example', {
columns: [
{ title: 'Ruta'},
{ title: 'Nombre_Negocio'},
{ title: 'Correo_electronico'},
{ title: 'Contraseña'},
{ title: 'Correo_Verificado'},
{ title: 'Clave_Aleatoria'},
{ title: 'Validaciones_Sospechosas'},
{ title: 'Reenvio_Realizado'},
],
data: dataSet
});