// =====================================
// TANGGAL DAN JAM REAL TIME
// =====================================

function updateDateTime() {

    const sekarang = new Date();

    const hari = [
        "Minggu",
        "Senin",
        "Selasa",
        "Rabu",
        "Kamis",
        "Jumat",
        "Sabtu"
    ];

    const bulan = [
        "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    ];

    const tanggal =
        hari[sekarang.getDay()] + ", " +
        sekarang.getDate() + " " +
        bulan[sekarang.getMonth()] + " " +
        sekarang.getFullYear();

    const jam =
        sekarang.getHours().toString().padStart(2, "0") + ":" +
        sekarang.getMinutes().toString().padStart(2, "0") + ":" +
        sekarang.getSeconds().toString().padStart(2, "0");

    const element = document.getElementById("tanggal");

    if (element) {

        element.innerHTML = tanggal + "<br>" + jam;

    }

}

setInterval(updateDateTime, 1000);

updateDateTime();


// =====================================
// ANIMASI CARD
// =====================================

document.addEventListener("DOMContentLoaded", function () {

    const cards = document.querySelectorAll(".card-dashboard");

    cards.forEach(function(card, index){

        card.style.opacity = "0";

        card.style.transform = "translateY(30px)";

        setTimeout(function(){

            card.style.transition = "0.5s";

            card.style.opacity = "1";

            card.style.transform = "translateY(0)";

        }, index * 150);

    });

});


// =====================================
// MENU AKTIF
// =====================================

const menu = document.querySelectorAll(".menu li");

menu.forEach(function(item){

    item.addEventListener("click", function(){

        menu.forEach(function(i){

            i.classList.remove("active");

        });

        item.classList.add("active");

    });

});


// =====================================
// HOVER CARD
// =====================================

const cards = document.querySelectorAll(".card-dashboard");

cards.forEach(function(card){

    card.addEventListener("mouseenter", function(){

        this.style.transform = "translateY(-8px)";

    });

    card.addEventListener("mouseleave", function(){

        this.style.transform = "translateY(0px)";

    });

});
// ===============================
// GRAFIK PEMINJAMAN
// ===============================

const ctx = document.getElementById('grafikPeminjaman');

if(ctx){

new Chart(ctx,{

type:'bar',

data:{

labels:[
'Jan',
'Feb',
'Mar',
'Apr',
'Mei',
'Jun',
'Jul',
'Agu',
'Sep',
'Okt',
'Nov',
'Des'
],

datasets:[{

label:'Jumlah Peminjaman',

data:[
0,0,0,0,0,0,0,0,0,0,0,0
],

borderRadius:8

}]

},

options:{

    responsive:true,

    maintainAspectRatio:false,

    plugins:{
        legend:{
            display:true
        }
    },

    scales:{
        y:{
            beginAtZero:true
        }
    }

}

});

}