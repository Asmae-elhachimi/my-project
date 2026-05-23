 @extends('Layouts.app')

@section('main')

<!-- HERO -->
 <div id="hero"
    style="
        background-image: url('{{ asset('images/image1.jpg') }}');
        background-size: cover;
        background-position: center;
        height: 120vh;
        display: flex;
        align-items: center;
        position: relative;
        transition: background-image 1s ease-in-out;
    "
>
    <!-- overlay -->
    <div style="
        background: rgba(0,0,0,0.55);
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    "></div>

    <!-- content -->
    <div style="
        position: relative;
        z-index: 2;
        color: white;
        max-width: 800px;
        padding-left: 70px;
    ">
        <h1 class="display-4">Location de voiture à Safi</h1>
        <p class="lead">Louez votre moyen de locomotion en un seul click !</p>
        <p>Meilleur prix assuré.</p>
        <p>Aucun frais de réservation.</p>
        <p>Meilleur rapport qualité-prix.</p>

        <a class="btn btn-danger btn-lg mt-3" href="/vehicules">
            Découvrir les véhicules
        </a>
    </div>

</div>

<!-- JS SLIDER -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const hero = document.getElementById("hero");

    if (!hero) return;

    let images = [
        "{{ asset('images/image1.jpg') }}",
        "{{ asset('images/image2.jpg') }}",
        "{{ asset('images/image3.jpg') }}"
    ];

    let i = 0;

    setInterval(function () {
        i = (i + 1) % images.length;
        hero.style.backgroundImage = "url('" + images[i] + "')";
    }, 3000);

});
</script>

@endsection