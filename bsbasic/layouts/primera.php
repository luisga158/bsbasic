    <!-- bootstrap modificado con css fucion para dark-teme bs, se crea la funcion js -->
    <!-- Inicio contenedor botones de secciones -->
    <div class="container-fluid px-1">
        <div class="container-flex p-3 bg-info text-white">
            <!-- Inicio botones -->
            <div class=" text-center">
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#vermap">Ver mapa</button>
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#wa">Work Area</button>
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#myappfiles">MyApp Files</button>
                <button class="btn btn-sm btn-primary" id="upModalnewRecurso" data-bs-toggle="modal" data-bs-target="#ModalnewRecurso">ModalSample</button>
            </div>
        </div>
    </div>
    <!-- Fin contenedor botones  -->
    <!-- Inicio secciones colapsables -->
    <!-- Seccion para crear y experimentar -->
    <!-- Seccion wa -->
    <div id="wa" class="row collapse show container-flex px-1 my-0 mx-0">
        <div class="col-12 bg-primary text-white container-flex p-3">
            Despliegue de items, con opcion de CRUD.<br>
            <div class="container">
                <?php
                include RAIZ . "/m/recursos/php/class/Cobjdb.php";
                echo '<h5>Seleccione la base de datos a trabajar</h5>';
                $databasesel = "";
                $obj = new Cobjdb('', $database, $server, $db_user, $db_pass);
                $obj->showrCObjeto();
                echo '<br><input type="button" onclick="seltblsactionauto()" class="btn btn-success btn-sm" value=" Seleccionar ">';
                ?>
            </div>
        </div>
    </div>
    <!-- Seccion myappfiles -->
    <div class="collapse container p-3 my-3 bg-dark border text-light" id="myappfiles">
        <div class="text-center">
            <div class="btn-group">
                <a type="button" class="btn btn-sm btn-primary text-dark" data-bs-toggle="collapse"
                    data-bs-target="#myappdescr">
                    <b>MyApp.php</b></a>
                <a type="button" class="btn btn-sm btn-light text-dark" data-bs-toggle="collapse"
                    data-bs-target="#collapsefuncjs">
                    <b>functions.js</b></a>
                <a type="button" class="btn btn-sm btn-danger text-light" data-bs-toggle="collapse"
                    data-bs-target="#cobjdbref">
                    <b>Cobjdb.php</b></a>
                <a type="button" class="btn btn-sm btn-info text-dark" data-bs-toggle="collapse"
                    data-bs-target="#collapsefuncjphp">
                    <b>Php files y Clases PHP</b></a>
            </div>
        </div>
        <div class="collapse container p-3 my-3 bg-light border text-dark" id="myappdescr">
            <em><b>MyApp descripcion inicial</b></em>
            <hr />
            <button type="button" class="btn  btn-sm btn-success" data-bs-toggle="collapse"
                data-bs-target="#include">Include:</button><br>
            <div id="include" class="collapse">
                Para seguridad -> php/looklgone.php<br>
                Para escribir html desde php -> lib/functHTMLwrite.php<br>
                Para usar arrays en el objeto matriz -> lib/varsMyApp.php<br>
            </div>
            <button type="button" class="btn  btn-sm btn-danger" data-bs-toggle="collapse"
                data-bs-target="#varphpyparms">Variables PHP y parametro correspondiente:</button><br>
            <div id="varphpyparms" class="collapse">
                $n=0; -> n<br>
                $frstime = 0; -> ft<br>
                $mnAct = 0; -> mn <mark>hay que eliminar esto</mark><br>
                $accion -> accion<br>
                $mycount = 0 -> mycount<br>
                $nmtbl = '' -> nmtbl y listsel <mark>si se reciben incluyen class Cobjbd y config</mark><br>
                $sel = '' -> listsel <mark>si se recibe $nmtbl = $sel</mark><br>
                Solo por POST -> atras y next, se usan para decrementar e incrementar $mycount respectivamente<br>
                Se agrego al atras, un si es mayor que 1, para evitar que pase a 0 y negativos.
            </div>
            <button type="button" class="btn  btn-sm btn-warning" data-bs-toggle="collapse" data-bs-target="#wrtinihd">Escribe
                el inicio de pagina y la head:</button><br>
            <div id="wrtinihd" class="collapse">
                <b>Usando:</b><br>
                1.- Headhtml($tiTle,$icoLnk,$nameC,$descR,$imgLnk)<br><br>
                Descripcion: Funcion que escribe el inicio de una pagina web, include in lib/functHTMLwrite.php.<br>
                Parametros: Titulo Tab, Icono Tab, meta: Key Words, meta: descripcion, meta: img when share<br><br>
                2.- LinkStyle()<br><br>
                Descripcion: Funcion que escribe las css y js y cierra head<br><br>
                Inicia: $mnAct = 0, si recibe par mn le da ese valor
            </div>
            <button type="button" class="btn  btn-sm btn-info" data-bs-toggle="collapse"
                data-bs-target="#bodystrct">Estructura de body:</button><br>
            <div id="bodystrct" class="collapse">
                maincontainer {id:class=hdcont,idprogcont:progcont}<br><br>
                hdcont {menusider, header{openNav:onclik,titles x pc y movil, logo}}<br><br>
                progcont{capa:capast,capastscrl:&lt;-,capaphp:capast,div1,id01:tabla}<br><br>
                1.- div maincontainer (que contendra todos los elementos de la pagína). Nombre var en JS: mainDiv.<br>
                1.1.- div hdcont<br>
                1.1.1.- menusider($mnAct): dibuja menu lateral <br>
                1.1.2.- header <br>
                1.1.2.1.- btn openNav <br>
                1.1.2.2.- span con titulo class: hdclgttl (show in pc) <br>
                1.1.2.3.- span con titulo class: hdclgltttl (show in movil)<br>
                1.1.2.4 img class hdclg <br>
                1.2.- div class progcont, id idprogcont<br>
                1.2.1.- div id: capa, class: capast (capa normal)<br>
                1.2.2.- div id: capastscrl, class: capastscrl (capa scrolable)<br>
                1.2.2.- div id: capaphp, class: capast (capa p/ interaccion con php)<br>
                1.2.3.- div id: div1 (capa auxiliar en caso de necesidad)<br>
                1.2.4.- table id: id01 (Modelo de tabla para customers.js)
            </div>
            <button type="button" class="btn  btn-sm btn-dark" data-bs-toggle="collapse"
                data-bs-target="#varsjsideach">Variables JS e id correspondiente:</button><br>
            <div id="varsjsideach" class="collapse">
                mainDiv: maincontainer<br>
                progDiv: div class progcont e id idprogcont<br>
                capaDiv: div class capast e id capa<br>
                capaDivScrl: div class capastscrl e id capastscrl<br>
                capaPHP: div class capast e id capaphp
                <hr>
                Linea final del script donde se definieron las variables anteriores, que inicia el programa.<br>
                document.body.onload = iniMyApp('.$mnAct.');
            </div>
            <button type="button" class="btn  btn-sm btn-primary" data-bs-toggle="collapse"
                data-bs-target="#detelcphp">Detalle y descripcion de elementos en capaPHP:</button><br>
            <div id="detelcphp" class="collapse ">
                La capaPHP tiene como primer parametro: $accion = $_GET o $_POST['accion'];<br>
                Inicia: $mycount = 0; Lo cambia si recibe por GET o POST 'mycount'
                <hr>
                <button type="button" class="btn  btn-sm btn-success" data-bs-toggle="collapse"
                    data-bs-target="#actprgrm">Acciones programadas</button>
                <div id="actprgrm" class="collapse">
                    <br><button type="button" class="btn  btn-sm btn-danger" data-bs-toggle="collapse"
                        data-bs-target="#actlogros">Obj Class Cobjdb</button>
                    <div id="actlogros" class="collapse container p-3 my-3 bg-info text-white">
                        En las siguientes acciones iniciamos desde el archivo de funciones de php.
                        <em>?accion=optabla</em><br>
                        (Sacamos así el antiguo actmgrmyapp. Se usa un obj. para manejar databases phpmyadmin).<br>
                        El cual usa el mismo objeto, para iniciar así:
                        <div class="container p-3 my-3 bg-dark text-white">
                            $obj = new Cobjdb("", $database, $server, $db_user, $db_pass);<br>
                            $obj->seltblFrmselact('myapp.php?mn=5&amp;mycount=0');<br>
                            Lo anterior devuelve un form con lista de tablas y acciones predeterminadas.<br>
                            Se puede crear una array con acciones para darle más versatilidad.
                        </div>
                        mn=5 es usado para mostrar la capa php. accion y nmtbl dependen de la seleccion<br>
                        Las siguientes acciones reciben el nombre de la tabla por parametro nmtbl, se almacena
                        $nmtbl<br>
                        Si recibe una de las acciones: shwtbl, wrttblcsv, wrttbljs, ó slideregs; se inicia:<br>
                        <div class="container p-3 my-3 bg-dark text-white">
                            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass);<br>
                            si accion:<br>
                            <mark style="padding:1px"><b>shwtbl: </b></mark><br>$obj->showrCObjeto();<br>
                            <mark style="padding:1px"><b>wrttblcsv:
                                </b></mark><br>$obj->wrttblcsv($nmtbl,"data/".$nmtbl);<br>echo 'El archivo csv de la
                            tabla '.$nmtbl.' ha sido creada';<br>
                            <mark style="padding:1px"><b>wrttbljs:
                                </b></mark><br>$obj->wrttbljs($nmtbl,"data/".$nmtbl);<br>echo 'El archivo js de la tabla
                            '.$nmtbl.' ha sido creada';<br>
                            <mark style="padding:1px"><b>slideregs:
                                </b></mark><br>$obj->drawFormseeksld($mycount,'myapp.php?mn=5&amp;accion=slideregs&amp;nmtbl='.$nmtbl);
                        </div>
                    </div>
                    <button type="button" class="btn  btn-sm btn-primary" data-bs-toggle="collapse"
                        data-bs-target="#actobjmtrz">Obj CMatrizMgr</button>
                    <div id="actobjmtrz" class="collapse container p-3 my-3 bg-info text-white">
                        Las siguientes acciones se basan usando un obj clase CMatrizMgr y las dos ultimas añaden un obj
                        Cobjdb.<br>
                        <div class="container p-3 my-3 bg-dark text-white">
                            $objarr = new CMatrizMgr(); <mark style="padding:1px">Se usa para todas las
                                acciones.</mark><br>
                            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass); <mark
                                style="padding:1px">Se usa para las acciones selrtrn y gettbl</mark><br>
                            si accion:<br>
                            <mark style="padding:1px"><b>arrpru:
                                </b></mark><br>$objarr->setdata($listservers,false,'',$hdarlcl,'','');<br>$objarr->drawFormseek($mycount,'myapp.php?mn=5&amp;accion=arrpru&amp;mycount='.$mycount);<br>
                            <mark style="padding:1px"><b>gettbl: </b></mark><br>$data = $obj->getData();<br>$hdarlcl =
                            $obj->getHddata();<br>$objarr->setdata($data,false,'',$hdarlcl,'','');<br>$objarr->drawFormseek($mycount,'myapp.php?&amp;mn=5&amp;accion=gettbl&amp;nmtbl=terceros');<br>
                            <mark style="padding:1px"><b>selrtrn: </b></mark><br>$data =
                            $obj->getcoldata('Etiqueta');<br>$det =
                            $obj->getcoldata('Funcion');<br>$objarr->setdatalist($data,$det);<br>$objarr->drawlistdet($sel);
                        </div>
                        La primera acción toma los datos de variables almacenadas en el archivo php de variables.<br>
                        Las dos siguientes extraen los datos de un obj clase Cobjdb, lo cual no es muy practico.<br>
                        Por ello estamos haciendo pruebas, unas con cokkies, no basto, o necesitamos aprender más de las
                        mismas.<br>
                        Asi que empece a trabajar con un archivo csv para guardar las tablas, desde crearlas.<br>
                        Una vez logrado eso podemos bajar los datos de phpmyadmin a csv y usarlos con el obj
                        CMatrizMgr<br>
                        Y viseversa.
                    </div>
                </div>
            </div>
        </div>
        <div class="collapse container p-3 my-3 bg-light border text-dark" id="collapsefuncjs">
            <a type="button" class="btn btn-block btn-info text-light" data-bs-toggle="collapse"
                data-bs-target="#collapseintro"><b>Introducción</b></a>
            <div class="collapse container p-3 my-3 bg-light border text-dark" id="collapseintro">
                En myapp.php definimos unas variables para las capas.<br>
                Si desea verlo. Despliegue <em><b>MyApp descripcion inicial</b></em> y presione el siguiente botón. <a
                    type="button" class="btn btn-sm btn-danger text-light" data-bs-toggle="collapse"
                    data-bs-target="#varsjsideach">Variables JS e id correspondiente:</a>
                <hr>
                Para nuestro analisis tengamos en cuenta la linea javascript que carga la pagina:<br>
                <em><b>document.body.onload = iniMyApp('.$mnAct.');</b></em> donde $mnAct=0, y cambia al recibir
                mn=X<br>
                Para nuestra app, solo estamos usando mn=0 y mn=5, veamos pues las funciones:
            </div>
            <hr>
            En funciones I vemos las funciones iniciales, resalto el uso de la funcion loadDocAjxEj, la cual puede
            encontrarse en los archivos que se carguen.<br>
            Actualmente en la seccion Documentación podemos ver ejemplos de dicha funcion, en los tres ultimos
            botones<br>
            Y en la misma seccion El boton 1 usa <em><b>phplnkycapa</b></em> y El boton 2 usa
            <em><b>windowblank</b></em><br>
            Tambien vemos el código del boton flotante lateral derecho "Limpiar".
            <hr>
            <button type="button" class="btn  btn-block btn-primary" data-bs-toggle="collapse"
                data-bs-target="#docfuncjs">Documentación funciones I:</button>
            <div id="docfuncjs" class="collapse table-responsive">
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nombre funcion</th>
                            <th>Opciones</th>
                            <th>Código</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-primary">
                            <td rowspan="2">iniMyApp(n)</td>
                            <td>n = 0</td>
                            <td>hidecapas(1);<br>loadDocAjxEj("data/cont/indice.txt","capa");</td>
                            <td>Carga en capa el contenido de indice.txt</td>
                        </tr>
                        <tr class="table-primary">
                            <td>n = 5</td>
                            <td>hidecapas(5);</td>
                            <td>Es el param. mn=5 y activa capaphp</td>
                        </tr>
                        <tr class="table-success">
                            <td rowspan="3">hidecapas(n)</td>
                            <td>para todo n</td>
                            <td>cleancapas();
                                <hr>$("#id01").hide();<br>$("#div1").hide();
                            </td>
                            <td>cleancapas(); vacia capaDiv y capaDivScrl
                                <hr>Vacia las capas y esconde capa div1 y tabla id01
                            </td>
                        </tr>
                        <tr class="table-success">
                            <td>n = 0</td>
                            <td>$("#capa").hide();<br>$("#capaphp").hide();<br>$("#capastscrl").show();</td>
                            <td>Hace visible la capa con scroll <em>capastscrl</em></td>
                        </tr>
                        <tr class="table-success">
                            <td>n = 5</td>
                            <td>$("#capa").hide();<br>$("#capastscrl").hide();<br>$("#capaphp").show();</td>
                            <td>Hace visible la <em>capaphp</em><br>Capa que utiliza los parametros via _Post y _Get en
                                el <em>Back-Page</em> para entregar el <em>Front-Page</em> deseado</td>
                        </tr>
                        <tr class="table-danger">
                            <td>loadDocAjxEj<br>(fullpathfile,cp)</td>
                            <td>fullpathfile = archivo<br>cp = capa</td>
                            <td>El archivo puede tener modelado html<br>La capa debe ser una de las definidas.<br>Ver
                                código en archivo fuente.</td>
                            <td>Carga el archivo fullpathfile en la capa cp</td>
                        </tr>
                        <tr class="table-primary">
                            <td>cleancapasbtn()</td>
                            <td>btn act</td>
                            <td>hidecapas(1);</td>
                            <td>Limpia capas. Creada para el boton flotante lateral derecho.</td>
                        </tr>
                        <tr class="table-warning">
                            <td>windowblank($lnk)</td>
                            <td>$lnk = ruta del link</td>
                            <td>window.open($lnk,'_blank');</td>
                            <td>Abre el link en una nueva pestaña.</td>
                        </tr>
                        <tr class="table-info">
                            <td rowspan="4">phplnkycapa($lnk,$cp)</td>
                            <td>$cp = 'capa'</td>
                            <td>var x = $("#capastscrl").load($lnk);</td>
                            <td>Para todas las opciones, solo cambia.<br>Para cp = 'capa' y 'capaphp': #capastscrl x
                                #capa</td>
                        </tr>
                        <tr class="table-info">
                            <td>$cp = 'capaphp'</td>
                            <td>hidecapas(n);</td>
                            <td>Para $cp : <em><b>'' = no aplica</b></em><br>'capa' n = 1; 'capastscrl' n = 0; 'capaphp'
                                n = 5;</td>
                        </tr>
                        <tr class="table-info">
                            <td>$cp = 'capastscrl'</td>
                            <td>capaDivScrl.innerHTML = '';</td>
                            <td>Para todos, solo cambia capaDivScrl<br>Para: $cp = 'capa' x capaDiv; 'capaphp' x
                                capaPHP;</td>
                        </tr>
                        <tr class="table-info">
                            <td>$cp = ''</td>
                            <td>iniMyApp(0);</td>
                            <td>Para todos los demás la ultima linea es:<br><em><b>capaDivId.innerHTML =
                                        x.innerHTML;</b></em></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <hr>
            <button type="button" class="btn btn-block btn-success" data-bs-toggle="collapse"
                data-bs-target="#docfuncjsii">Documentación funciones II:</button>
            <div id="docfuncjsii" class="collapse table-responsive">
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th>Grupos de funcion</th>
                            <th>Funcion</th>
                            <th>Opciones</th>
                            <th>Código</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-primary">
                            <td rowspan="2">Referencia<br>de<br>ejemplos<br>w3js</td>
                            <td rowspan="2">expw3js(n)</td>
                            <td>n=1</td>
                            <td>hidecapas(2);<br>$("#id01").show();<br>w3.getHttpObject("data/js/customers.js",
                                myFunction);<br>function myFunction(x) { w3.displayObject("id01", x); }</td>
                            <td>Muestra la tabla de un archivo js.</td>
                        </tr>
                        <tr class="table-primary">
                            <td>n=2</td>
                            <td>hidecapas(1);<br>w3.getHttpObject("data/js/customers.js", myFunction2);<br>function
                                myFunction2(x)
                                {<br>console.log(Object.getPrototypeOf(x));<br>console.log(Object.values(x));<br>arsmpl
                                = new Array(Object.values(x));<br>console.log(arsmpl);<br>capaDiv.innerHTML = 'Ver
                                valores por consola, exploracion en w3 ';<br>}</td>
                            <td>Muestra valores por consola de la tabla</td>
                        </tr>
                        <tr class="table-success">
                            <td rowspan="4">
                                Funciones<br>para<br>facilitar<br>la<br>interaccion<br>con<br>Popup<br>boxes<br>alertas
                            </td>
                            <td>toconfirmbxej($txt)</td>
                            <td>$txt</td>
                            <td>function toconfirmbxej($txt) {<br>var x;<br>var r = confirm($txt);<br>alert(r);<br>if (r
                                == true) { x = "You pressed OK!";<br>} else { x = "You pressed
                                Cancel!";}<br>alert(x);<br>}</td>
                            <td>Usada para ver ejemplo de alerta de confirmacion en experimentos.</td>
                        </tr>
                        <tr class="table-success">
                            <td>toconfirmbx($txt)</td>
                            <td>$txt</td>
                            <td>var x;<br>var r = confirm($txt);<br>return r;</td>
                            <td>Show alert confirm y retorna true or false segun btn presionado</td>
                        </tr>
                        <tr class="table-success">
                            <td>toprontboxej()</td>
                            <td></td>
                            <td>var x;<br>var site = prompt("Please enter Something", "Write Here Something");<br>if
                                (site != null) {<br>x = "Welocme at " + site + "! Have a good day";<br>alert (x);<br>}
                            </td>
                            <td>Usada para ver ejemplo de alerta tipo pront en experimentos</td>
                        </tr>
                        <tr class="table-success">
                            <td>rtrnprontbox($txt)</td>
                            <td>$txt</td>
                            <td>var x;<br>var site = prompt($txt, "");<br>if (site != null) { return x; }</td>
                            <td>Show alert tipo pront y retorna el dato ingresado</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="collapse container p-3 my-3 bg-primary border text-light" id="cobjdbref">
            <div class="btn-group text-center">
                <a type="button" class="btn btn-sm btn-info text-dark" data-bs-toggle="collapse"
                    data-bs-target="#declaobjdb">
                    <b>Declaración: </b></a>
                <a type="button" class="btn btn-sm btn-light text-dark" data-bs-toggle="collapse"
                    data-bs-target="#vargrupobjdb">
                    <b>Grupos de variables: </b></a>
                <a type="button" class="btn btn-sm btn-danger text-light" data-bs-toggle="collapse"
                    data-bs-target="#declaobjfnctns">
                    <b>Funciones: </b></a>
            </div>
            <div class="collapse container p-3 my-3 bg-primary border text-light" id="declaobjdb">
                <em>$obj = new Cobjdb($tablenm, $db, $host, $user, $pass);</em><br>
                Descripción:<br>
                <ul>Variables entregadas:
                    <li>$tablenm = Nombre de la tabla si no se entrega, llena lista con las tablas de $database</li>
                    <li>$db = Nombre de la base de datos.</li>
                    <li>$host = Nombre del servidor para conexión.</li>
                    <li>$user = Nombre del usuario para conexión.</li>
                    <li>$pass = Contraseña del usuario para conexión.</li>
                </ul>
            </div>
            <div class="collapse container p-3 my-3 bg-light border text-dark" id="vargrupobjdb">
                <div class="row">
                    <div class="col-sm-4">De conexion y construccion:</div>
                    <div class="col-sm-6">host, user, pass - db</div>
                </div>
                <div class="row">
                    <div class="col-sm-4">De lectura o seleccion sql:</div>
                    <div class="col-sm-6">db, tablenm</div>
                </div>
                <div class="row">
                    <div class="col-sm-4">Información de campos:</div>
                    <div class="col-sm-6">tpar, lenar, banar, hddata -> Son arrays con tipo, largo, flags, y encabezados
                        de tabla</div>
                </div>
                <div class="row">
                    <div class="col-sm-4">De tabla o base de datos:</div>
                    <div class="col-sm-6">data, tblsdb, numfilas, numcols -> Datos de la tabla con medidas o arrays de
                        db y tablas</div>
                </div>
                <div class="row">
                    <div class="col-sm-4">Para formularios:</div>
                    <div class="col-sm-6">arcolno, se especifica con setArcolno($ar)<br>donde $ar contiene los nombres
                        de los encabezados a no mostrar al dibujar formulario</div>
                </div>
                <div class="row">
                    <div class="col-sm-4">Para datos tipicos de arcolno:</div>
                    <div class="col-sm-6">tstmp, y ord -> encabezados de la tabla correpondientes al timestamp y el
                        ordinal autoincrement en caso de tenerlos, se especifican con setTstmp($ts) y setOrd($o), o todo
                        con setdtno($ar,$tm,$or)</div>
                </div>
                <br>
                <b>Nota:</b><br> Si la tabla tiene campos que el usuario no debe ver o llenar en el formulario, es
                necesario despues de su construccion<br>
                especificar dichos datos con arcolno, tstmp, y ord.<br>
                Para facilitar esto esta la function setdtno($ar,$tm,$or),donde $ar es arcolno, $tm y $or el encabezado
                de timestamp y ordinal.<br>
                Si no tenemos timestamp u ordinal en la tabla los definimos vacios ('').
            </div>
            <div class="collapse container p-3 my-3 bg-light border text-dark" id="declaobjfnctns">
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nombre funcion</th>
                            <th>Opciones</th>
                            <th>Código</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-primary">
                            <td colspan="4">construct($tablenm, $db, $host, $user, $pass)</td>
                        </tr>
                        <tr class="table-primary">
                            <td></td>
                            <td colspan="3">constrido el objeto sin tabla solo carga $tblsdb igual a $data con un array de las bases de datos.</td>
                        </tr>
                        <tr class="table-primary">
                            <td></td>
                            <td colspan="3">constrido el objeto con tabla carga $data (tabla), $hddata (encabezados), $numfilas, $numcols</td>
                        </tr>
                        <tr class="table-primary">
                            <td></td>
                            <td colspan="3">ademas de $tpar, $lenar, $banar (arrays con tipo, largo, flags)</td>
                        </tr>
                        <tr class="table-primary">
                            <td></td>
                            <td colspan="3">Si la tabla codmundane existe carga: $cityar, $cityNm, y $cityCd (funcion innecesaria si no se usa CodDANE)</td>
                        </tr>
                        <tr class="table-primary">
                            <td></td>
                            <td colspan="3">$cityar = array(Ciudad,Código DANE ciudad,Departamento,Ciudad - Departamento,Repeticiones Ciudad)</td>
                        </tr>
                        <tr class="table-primary">
                            <td colspan="2">$cityNm = Ciudad - Departamento</td>
                            <td colspan="2">$cityCd = Código DANE ciudad</td>
                        </tr>
                        <tr class="table-success">
                            <td>getData()</td>
                            <td>no necesita</td>
                            <td colspan="2">Retorna un array con la tabla completa.</td>
                        </tr>
                        <tr class="table-danger">
                            <td>getNumfilas()</td>
                            <td>no necesita</td>
                            <td colspan="2">Retorna el numero de filas de la tabla y array.</td>
                        </tr>
                        <tr class="table-warning">
                            <td>getNumcols()</td>
                            <td>no necesita</td>
                            <td colspan="2">Retorna el numero de columnas de la tabla y array.</td>
                        </tr>
                        <tr class="table-info">
                            <td>getHddata()</td>
                            <td>no necesita</td>
                            <td colspan="2">Retorna un array con los encabezados de la tabla.</td>
                        </tr>
                        <tr class="table-primary">
                            <td>getTblsdb()</td>
                            <td>no necesita</td>
                            <td colspan="2">Retorna un array con las tablas de la base de datos entregada.</td>
                        </tr>
                        <tr class="table-success">
                            <td>getTablenm()</td>
                            <td>no necesita</td>
                            <td colspan="2">Retorna el nombre de la tabla.</td>
                        </tr>
                        <tr class="table-danger">
                            <td>getArcolno()</td>
                            <td>no necesita</td>
                            <td colspan="2">Retorna los encabezados no visibles.</td>
                        </tr>
                        <tr class="table-warning">
                            <td rowspan="2">setArcolno($ar)</td>
                            <td colspan="3">$ar = encabezados a no visualizar por el usuario.</td>
                        </tr>
                        <tr class="table-warning">
                            <td colspan="3">Determina los encabezados no visibles.</td>
                        </tr>
                        <tr class="table-info">
                            <td rowspan="2">setTstmp($ts)</td>
                            <td colspan="3">$ts = nombre del encabezado del timestamp, de haberlos en la tabla, debe ser igual que en $arcolno</td>
                        </tr>
                        <tr class="table-info">
                            <td colspan="3">Determina uno de los encabezados no visibles programado por defecto.</td>
                        </tr>
                        <tr class="table-primary">
                            <td rowspan="2">setOrd($o)</td>
                            <td colspan="3">$o = nombre del encabezado para el id u ordinal, de haberlo en la tabla, debe ser igual que en $arcolno</td>
                        </tr>
                        <tr class="table-primary">
                            <td colspan="3">Determina uno de los encabezados no visibles programado por defecto.</td>
                        </tr>
                        <tr class="table-success">
                            <td>setdtno($ar,$tm,$or)</td>
                            <td colspan="3">En una funcion realiza las tres anteriores, para ahorrar tiempo.</td>
                        </tr>
                        <tr class="table-danger">
                            <td>showrCObjeto()</td>
                            <td colspan="3">Lista de bases de datos sin tabla, con tabla dibuja tabla.</td>
                        </tr>
                        <tr class="table-warning">
                            <td>drawtblinfo()</td>
                            <td colspan="3">Muestra los encabezados y atributos de la tabla.</td>
                        </tr>
                        <tr class="table-info">
                            <td>getrowdata($id,$colid)</td>
                            <td>$id, y $colid.</td>
                            <td colspan="2">Devuelve registro en array. id = valor a buscar, colid = encabezado donde buscar.</td>
                        </tr>
                        <tr class="table-primary">
                            <td>drawrowdata($id,$colid)</td>
                            <td>$id, y $colid.</td>
                            <td colspan="2">Draw registro en array. id = valor a buscar, colid = encabezado donde buscar.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="collapse container p-3 my-3 bg-light border text-dark" id="collapsefuncjphp">
            <div class="btn-group text-center">
                <a type="button" class="btn btn-sm btn-success" data-bs-toggle="collapse"
                    data-bs-target="#collapseCobjPhpWrt">
                    <b>Clase CobjPhpWrt</b></a>
            </div>
            <div id="collapseCobjPhpWrt" class="collapse table-responsive">
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nombre funcion</th>
                            <th>Opciones</th>
                            <th>Código</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-primary">
                            <td>Declaración</td>
                            <td colspan="2">$obj = new CobjPhPWrt();</td>
                            <td>No necesita parametros, pero se puede crear un constructor que los reciba.</td>
                        </tr>
                        <tr class="table-primary">
                            <td>Variables</td>
                            <td colspan="3">$arhtml = array($arhtmlI,$ardtejI,$arLngChSet,$arCss,$arScr); y $arMtDt =
                                array(array(tipolabel,label,cont)..)<br></td>
                        </tr>
                        <tr class="table-success">
                            <td>$arhtmlI</td>
                            <td colspan="3">Contiene las lineas iniciales de una página web en español hasta la head.
                            </td>
                        </tr>
                        <tr class="table-success">
                            <td>$ardtejI</td>
                            <td colspan="3">Contiene titulo de la pagina e imagen del icono de la pagina.</td>
                        </tr>
                        <tr class="table-success">
                            <td>$arLngChSet</td>
                            <td colspan="3">Datos del idioma, viewport, y otras lineas full que se quieran adicionar.
                            </td>
                        </tr>
                        <tr class="table-success">
                            <td>$arCss</td>
                            <td colspan="3">Contiene los enlaces a los archivos css.</td>
                        </tr>
                        <tr class="table-success">
                            <td>$arScr</td>
                            <td colspan="3">Contiene los enlaces a los archivos de scrip, tipo js.</td>
                        </tr>
                        <tr class="table-success">
                            <td>$arMtDt</td>
                            <td colspan="3">Contiene los datos tipo de etiqueta, nombre etiqueta y contenido. Una array
                                por cada metadato.</td>
                        </tr>
                        <tr class="table-primary">
                            <td colspan="2">IniPageNoBodyBgn($arhtml,$arMtDt)</td>
                            <td colspan="2">Escribe el contenido HTML, hasta cerrar head.</td>
                        </tr>
                        <tr class="table-info">
                            <td colspan="2">IniPage($arhtml,$arMtDt)</td>
                            <td colspan="2">Escribe el contenido HTML, hasta abrir body.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Fin secciones colapsables -->
    <!-- Encabezado navbar - container fluid con encabezado y margen top para navbar fija -->
    <div class="container-fluid text-center my-2">
        <h3><i class="fa fa-car" style="font-size:30px;color:red;"></i> Contenedor de botones que despliegan contenido</h3>
    </div>
    <!-- Seccion de mapa -->
    <div class="collapse container-fluid p-3" id="vermap">
        <div class="mapfrm text-center">
            <iframe class="mapfrm" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d497.83305995837713!2d-76.52526451508179!3d3.4315917500027915!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e30a6ed1f7661e9%3A0x5574feaa761207ee!2sCompuLG%20-%20Reparaci%C3%B3n%20y%20Mantenimiento%20de%20computadores%20-%20Creaci%C3%B3n%20de%20sitios%20web%20-%20Asesor%C3%ADa%20tecnol%C3%B3gica%20y%20mucho%20m%C3%A1s!5e0!3m2!1ses-419!2sco!4v1745894807191!5m2!1ses-419!2sco" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

        </div>
    </div>
    <!-- Seccion de acompañamiento mostrando el bloque de tamaño diferente -->
    <div class="container p-3 my-3 text-bg-dark animate__animated animate__backInDown"><i class="fa-solid fa-face-smile" style="font-size:30px;color:yellow;"></i> - Simplificando el espacio.</div>
    <!-- Inicio botones -->
    <div class="container-flex p-3 my-1 text-bg-info">
        <!-- Inicio botones -->
        <div class=" text-center">
            <div class="h5">A continuacion - Cada boton una pagina, desarrollo o funcion - Menu auxiliar</div>
            <hr>
            <a type="button" href="referencia" class="btn btn-primary">Referencia</a>
            <a type="button" href="primera" class="btn btn-danger">Primera</a>
            <hr>
            <div class="h6 text-bg-dark p-2 my-3">
                <img class="animate__animated animate__heartBeat animate__infinite infinite" src="https://img.icons8.com/?size=50&id=e1GFi02rCDbK&format=png&color=000000"> Ver en referencia y primera - Contenedor de botones que despliegan contenido
            </div>
        </div>
    </div>
    <!-- Modals Forms -->
    <div class="modal fade" id="ModalnewRecurso" tabindex="-1" aria-labelledby="ModalnewRecurso" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="m-0 font-weight-bold text-primary">Crear recurso</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <form class="was-validated" onsubmit=validrecurso()>
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <label for="namerecurso" class="form-label">Nombre:</label>
                                <input type="text" class="form-control" id="namerecurso"
                                    placeholder="Digite un Nombre para el recurso" required>
                                <div class="valid-feedback">Valido.</div>
                                <div class="invalid-feedback">Por favor llene este campo.</div>
                            </div>
                            <div class="col-sm-6">
                                <label for="linkrecurso" class="form-label">Enlace:</label>
                                <input type="text" class="form-control" id="linkrecurso"
                                    placeholder="Digite o pegue el enlace del recurso." required>
                                <div class="valid-feedback">Valido.</div>
                                <div class="invalid-feedback">Por favor llene este campo.</div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12 mb-3 mb-sm-0">
                                <label for="descrecurso" class="form-label">Descripcion:</label>
                                <input type="textarea" class="form-control" id="descrecurso"
                                    placeholder="Describa el el recurso">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="catrecurso" class="form-label">Categoria:</label>
                                <input type="text" class="form-control" id="catrecurso"
                                    placeholder="Digite una categoria para el recurso.">
                            </div>
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <label for="sbcatrecurso" class="form-label">Subcategoria:</label>
                                <input type="text" class="form-control" id="sbcatrecurso"
                                    placeholder="Digite una sub categoria para el recurso.">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="temarecurso" class="form-label">Tema:</label>
                                <input type="text" class="form-control" id="temarecurso"
                                    placeholder="Digite un tema para el recurso.">
                            </div>
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <label for="sbtemarecurso" class="form-label">Subtema:</label>
                                <input type="text" class="form-control" id="sbtemarecurso"
                                    placeholder="Digite un sub tema para el recurso.">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="tiporecurso" class="form-label">Tipo:</label>
                                <input type="text" class="form-control" id="tiporecurso"
                                    placeholder="Digite un tema para el recurso.">
                            </div>
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <label for="sbtiporecurso" class="form-label">Subtipo:</label>
                                <input type="text" class="form-control" id="sbtiporecurso"
                                    placeholder="Digite un sub tema para el recurso.">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12 mb-3 mb-sm-0">
                                <label for="lblscrecurso" class="form-label">Etiquetas:</label>
                                <input type="textarea" class="form-control" id="lblscrecurso"
                                    placeholder="Digite etiquetas separadas por comas sobre el recurso">
                            </div>
                        </div>
                        <button onclick=validrecurso() class="btn btn-success btn-user btn-block">Crear Recurso</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function validrecurso() {
            namerecurso = document.getElementById('namerecurso');
            linkrecurso = document.getElementById('linkrecurso');
            descrecurso = document.getElementById('descrecurso');
            catrecurso = document.getElementById('catrecurso');
            sbcatrecurso = document.getElementById('sbcatrecurso');
            temarecurso = document.getElementById('temarecurso');
            sbtemarecurso = document.getElementById('sbtemarecurso');
            tiporecurso = document.getElementById('tiporecurso');
            sbtiporecurso = document.getElementById('sbtiporecurso');
            lblscrecurso = document.getElementById('lblscrecurso');
            myModal = document.getElementById('myModal');
            if (namerecurso.value === '') {
                alert('El campo nombre es obligatorio');
                namerecurso.focus();
                //event.preventDefault();
                //event.stopPropagation();
                return false;
            } else if (linkrecurso.value === '') {
                alert('El campo enlace es obligatorio');
                linkrecurso.focus();
                //event.preventDefault();
                //event.stopPropagation();
                return false;
            } else {
                console.log('is inside');
                /*myModal.classList.add('show');
                myModal.setAttribute('style','display:block');*/
                event.preventDefault();
                event.stopPropagation();
            }
        }
    </script>
