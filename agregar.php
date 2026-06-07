<?php
    $pageTitle = "Agregar";
    $current_page = isset($_GET['page']) ? $_GET['page'] : 'agregar';

    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/side_bar.php';
?>
<div class="w3-container">
    <!--***********-->
    <!-- MAIN CODE -->

    <br>
    <form>
        <div class="w3-card">
            <div class="w3-container w3-blue">
                <h2>Boleta de Inscripción</h2>
            </div>
            <br>
            <div class="w3-row-padding">
                <!-- INFORMACION PERSONAL -->
                <div class="w3-container w3-card w3-half">
                    <div class="w3-container w3-blue">
                        <h2>Información Personal</h2>
                    </div>
                    <br>
                    <div class="w3-container">
                        <div class="w3-row-padding">
                            <div class="w3-third">
                                <label>Nombre(s):</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="John">        
                            </div>
                            <div class="w3-third">
                                <label for="">Apellido Paterno:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Doe">
                            </div>
                            <div class="w3-third">
                                <labell>Apellido Materno:</labell>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Doe">
                            </div>
                        </div>
                        <br>
                        <div class="w3-row-padding">
                            <div class="w3-third">
                                <label for="">Fecha de nacimiento:</label>
                                <input type="date" class="w3-input">
                            </div>
                            <div class="w3-third">
                                <label for="">Sexo:</label>
                                <br>
                                <div class="w3-center">
                                    <input type="radio" name="gender" class="w3-radio" value="male">
                                    <label for="">Hombre</label>
                                    <input type="radio" name="gender" class="w3-radio" value="female">
                                    <label for="">Mujer</label>
                                </div>
                            </div>
                            <div class="w3-third">
                                <label for="">Estado civil:</label>
                                <select name="option" id="" class="w3-select">
                                    <option value="" disabled selected>Selecciona una opción</option>
                                    <option value="soltero">Solter@</option>
                                    <option value="divorciado">Divorciad@</option>
                                    <option value="viudo">Viud@</option>
                                    <option value="separado">Separad@</option>
                                </select>
                            </div>
                        </div>
                        <br>
                        <div class="w3-row-padding">
                            <div class="w3-half">
                                <label for="">CURP</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="XEXX010101HNEXXXA4">
                            </div>
                            <div class="w3-half">
                                <label for="">Clave de Elector</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="GMVLMR80070501M100">
                            </div>
                        </div>
                        <br>
                    </div>
                </div>
                <!-- INFORMACION PERSONAL -->
                
                <!-- DOMICILIO ACTUAL -->
                <div class="w3-container w3-card w3-half">
                    <div class="w3-container w3-blue">
                        <h2>Domicilio actual</h2>
                    </div>
                    <br>
                    <div class="w3-container">
                        <label for="">Nacionalidad:</label>
                        <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="MEXICANA">
                        <br>
                        <div class="w3-row-padding">
                            
                            <div class="w3-third">
                                <label for="">Calle:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Av. Central">
                            </div>

                            <div class="w3-third">
                                <label for="">Mz y Lt:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Mz 10 Lt 10 Int 3 Dep 1">
                            </div>
                            
                            <div class="w3-third">
                                <label for="">Codigo Postal:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" placeholder="55075" pattern="[0-9]{5}" class="w3-input">
                            </div>
                        </div>
                        <br>
                        <div class="w3-row-padding">
                            <div class="w3-half">
                                <label for="">Colonia:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Las Americas">
                            </div>
                            <div class="w3-half">
                                <label for="">Municipio:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Ecatepec de Morelos">
                            </div>
                        </div>
                        <br>
                    </div>
                </div>
                <!-- DOMICILIO ACTUAL -->
                <br>
            </div>
            <br>
            <div class="w3-row-padding">
                <!-- CONTACTO -->
                <div class="w3-container w3-card w3-auto">

                    <!-- INFORMACION DE CONTACTO -->
                    <div class="w3-container w3-blue">
                        <h2>Información de contacto</h2>
                    </div>
                    <br>
                    <div class="w3-container">
                        <div class="w3-row-padding">
                            <div class="w3-half">
                                <label for="">Correo electronico:</label>
                                <input type="email" class="w3-input" placeholder="johndoe@gmail.com">
                            </div>
                            <div class="w3-half">
                                <label for="">Numero de telefono:</label>
                                <input type="tel" class="w3-input" placeholder="5511223344">
                            </div>
                        </div>
                        <br>
                    </div>
                    <!-- INFORMACION DE CONTACTO -->


                    <!-- INFORMACION DE EMERGENCIA -->
                    <div class="w3-container w3-blue">
                        <h2>Información de emergencia</h2>
                    </div>
                    <br>
                    <div class="w3-container">
                        <div class="w3-row-padding">
                            <div class="w3-third">
                                <label for="">Nombre:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Jane Doe">
                            </div>
                            <div class="w3-third">
                                <label for="">Telefono:</label>
                                <input type="tel" class="w3-input" placeholder="5511223344">
                            </div>
                            <div class="w3-third">
                                <label for="">Parentezco:</label>
                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="w3-input" placeholder="Padre">
                            </div>
                        </div>
                        <br>
                    </div>
                    <!-- INFORMACION DE EMERGENCIA -->

                </div>
                <!-- CONTACTO -->


            </div>
            <br>
            <!-- BOTONES INFERIORES -->
            <div class="w3-row-padding">
                <div class="w3-center">
                    <input type="reset" class="w3-button w3-red w3-hover-pale-red">
                    <input type="submit" class="w3-button w3-blue w3-hover-pale-green">
                </div>
                <br>
            </div>
            <!-- BOTONES INFERIORES -->
        </div>
    </form>

    <!-- MAIN CODE -->
    <!--***********-->
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?> 
