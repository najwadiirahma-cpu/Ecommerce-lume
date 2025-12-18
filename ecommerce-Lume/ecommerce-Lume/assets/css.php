<style>
.carousel-item img {
    height: 480px;
    object-fit: cover;
    object-position: center;
}
<style>
.carousel-item img {
    height: 480px;
    object-fit: cover;
    object-position: center;
}

/* Overlay hitam transparan */
.carousel-item {
    position: relative;
}

.carousel-item::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.35); 
    z-index: 1;
}

/* Caption agar di depan overlay */
.carousel-caption {
    z-index: 2;
}
</style>
