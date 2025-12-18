<?php include '../includes/header.php'; ?>
<?php include '../assets/css.php'; ?>

<!-- HERO -->
<section class="container-fluid py-4" style="background:#000;">
    <div class="d-flex justify-content-center">
        <div class="position-relative" style="max-width:1200px; width:100%;">

            <!-- IMAGE -->
            <img src="https://i.pinimg.com/1200x/5f/d3/4a/5fd34a9fdf736ade02ff6af63f46410b.jpg"
                 class="w-100 rounded"
                 style="height:450px; object-fit:cover;">

            <!-- DARK OVERLAY -->
            <div class="position-absolute top-0 start-0 w-100 h-100 rounded"
                 style="background:rgba(0,0,0,0.45);"></div>

            <!-- TEXT -->
            <div class="position-absolute top-50 start-50 translate-middle text-light text-center">
                <h1 class="fw-bold display-6">Size Guide</h1>
                <p class="small">Find your perfect jewelry fit</p>
            </div>

        </div>
    </div>
</section>


<!-- RING SIZE GUIDE -->
<section class="py-5" style="background:#0b0b0b;">
    <div class="container text-light">
        <h3 class="fw-bold mb-4 text-center">Ring Size Guide</h3>

        <div class="row align-items-center">

            <div class="col-md-6">
                <img src="../assets/img/cincin.png"
                     class="img-fluid rounded">
            </div>

            <div class="col-md-6">
                <p class="small">
                    Cara menentukan ukuran cincin:
                </p>
                <ul class="small">
                    <li>Gunakan benang atau kertas kecil</li>
                    <li>Lilitkan di jari yang ingin diukur</li>
                    <li>Gunakan penggaris untuk mengetahui panjangnya</li>
                    <li>Cocokkan dengan tabel ukuran global</li>
                </ul>

                <table class="table table-dark table-striped small">
                    <thead>
                        <tr>
                            <th>Diameter (mm)</th>
                            <th>Circumference (mm)</th>
                            <th>Size</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>15.3</td><td>48.0</td><td>8</td></tr>
                        <tr><td>15.6</td><td>49.0</td><td>9</td></tr>
                        <tr><td>16.0</td><td>50.3</td><td>10</td></tr>
                        <tr><td>16.3</td><td>51.2</td><td>11</td></tr>
                        <tr><td>16.6</td><td>52.1</td><td>12</td></tr>
                        <tr><td>17.0</td><td>53.4</td><td>13</td></tr>
                        <tr><td>17.3</td><td>54.3</td><td>14</td></tr>
                        <tr><td>17.7</td><td>55.6</td><td>15</td></tr>
                        <tr><td>18.0</td><td>56.5</td><td>16</td></tr>
                        <tr><td>18.3</td><td>57.5</td><td>17</td></tr>
                        <tr><td>18.7</td><td>58.7</td><td>18</td></tr>
                        <tr><td>19.0</td><td>59.7</td><td>19</td></tr>
                        <tr><td>19.4</td><td>60.9</td><td>20</td></tr>
                        <tr><td>19.8</td><td>62.2</td><td>21</td></tr>
                        <tr><td>20.2</td><td>63.4</td><td>22</td></tr>
                        <tr><td>20.6</td><td>64.7</td><td>23</td></tr>
                        <tr><td>21.0</td><td>65.9</td><td>24</td></tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<!-- NECKLACE LENGTH GUIDE -->
<section class="py-5" style="background:#5b4c66;">
    <div class="container text-light text-center">

        <h3 class="fw-bold mb-4">Necklace Length Guide</h3>

        <img src="https://i.pinimg.com/1200x/81/d3/6a/81d36a202c372d8ebd18632e4f8698e0.jpg" 
             class="img-fluid rounded mb-4" style="max-width:450px;">

        <p class="small">
            <ul class="text-start ms-5">
                <li><strong>40 cm:</strong> Choker length (melingkar pas di leher)</li>
                <li><strong>45 cm:</strong> Princess length (jatuh tepat di tulang selangka) - <em>Most Popular</em></li>
                <li><strong>50 cm:</strong> Matinee length (di bawah tulang selangka)</li>
                <li><strong>55 cm:</strong> Di atas dada</li>
                <li><strong>60 cm:</strong> Panjang, jatuh di area dada</li>
            </ul>
        </p>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
