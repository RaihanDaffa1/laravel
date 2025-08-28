<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    

/*-----------------------------------*\
#style.css
\*-----------------------------------*/

/**
* copyright 2023 DuoDevs
*/





/*-----------------------------------*\
#CUSTOM PROPERTY
\*-----------------------------------*/

:root {

/**
* COLORS
*/

--white: hsl(0, 0%, 100%);
--antiflas-white: hsl(0, 0%, 93%);
--white-alpha: hsla(0, 0%, 100%, 0.2);
--night: hsl(0, 0%, 7%);
--mantis: hsl(105, 51%, 58%);
--platinum: hsla(0, 0%, 87%, 1);

/* text colors */

--white-alpha-90: hsl(0, 0%, 98%);
--white-alpha-70: hsla(0, 0%, 100%, 0.149);
--silver: hsl(0, 0%, 80%);
--forest-green: hsl(121, 73%, 36%);
--battleship-gray: hsl(0, 0%, 53%);
--dim-gray: hsl(0, 0%, 45%);
--charcoal: hsl(231, 14%, 29%);
--jet: hsl(0, 0%, 20%);
--raisin-black: hsl(222, 20%, 17%);
--dark-raisinBlack: hsl(230, 19%, 13%);
--black: hsl(0, 0%, 0%);

/* border colors */

--border-gray: hsla(0, 0%, 100%, 0.102);
--border-antiflas-white: hsl(0, 0%, 93%);
--border-platinum: hsl(0, 0%, 87%);
--border-silver: hsl(0, 0%, 80%);


/**
* TYPOGRAPHY
*/

/* font family */
--fontFamily_Inter_sans-serif: 'Inter', sans-serif;
--fontFamily_Oswald_sans-serif: 'Oswald', sans-serif;
--fontFamily_Outfit_sans-serif: 'Outfit', sans-serif;

/* font size */
--fs-1: 16.0rem;
--fs-2: 5.2rem;
--fs-3: 4.2rem;
--fs-4: 4.0rem;
--fs-5: 3.2rem;
--fs-6: 2.6rem;
--fs-7: 2.0rem;
--fs-8: 1.8rem;
--fs-9: 1.7rem;
--fs-10: 1.6rem;
--fs-11: 1.5rem;
--fs-12: 1.4rem;
--fs-13: 1.0rem;


/* font weight */
--weight-light: 300;
--weight-regular: 400;
--weight-medium: 500;
--weight-semiBold: 600;
--weight-bold: 700;
--weight-extraBold: 800;

/* line height */
--lineHeight-1: 1;
--lineHeight-2: 1.3;
--lineHeight-3: 1.7;
--lineHeight-4: 1.5;

/* letter spacing */
--letter-spacing-1: -0.2px;
--letter-spacing-2: 0.1px;
--letter-spacing-3: -2px;
--letter-spacing-4: -1.8px;
--letter-spacing-5: 5px;



/**
* SPACING
*/

--section-padding: 90px;
--section-padding-inline: 30px;



/**
* BOX SHADOW
*/

--shadow-1: 3px 3px 9px rgba(164,164,186,.5);


/**
* BORDER RADIUS
*/

--radius-1: 6px;
--radius-2: 5px;
--radius-3: 3px;
--radius-circle: 50%;


/**
* TRANSITION
*/

--transition-1: all 0.25s ease 0s;
--transition-2: .5s;
--transition-3: .3s;
--transition-4: .2s ease;
--transition-5: 0.2s ease-out;

}




/*-----------------------------------*\
#RESET
\*-----------------------------------*/

*,
*::before,
*::after {
margin: 0;
padding: 0;
box-sizing: border-box;
}

li { list-style: none; }

a,
img,
span,
input,
button,
ion-icon { display: block; }

a {
text-decoration: none;
color: inherit;
}

img { height: auto; }

input { outline: none; }

input,
button {
background: none;
border: none;
font: inherit;
color: inherit;
}

html {
font-family: var(--fontFamily_Inter_sans-serif);
font-size: 10px;
scroll-behavior: smooth;
}

body {
background-color: var(--white);
color: var(--dim-gray);
font-size: 1.6rem;
font-weight: var(--weight-regular);
line-height: var(--lineHeight-2);
letter-spacing: var(--letter-spacing-1);
}







/*-----------------------------------*\
#REUSED STYLE
\*-----------------------------------*/

.section .container {
padding-block: var(--section-padding);
padding-inline: var(--section-padding-inline);
}

.h1,
.h2,
.h3,
.h4 {
font-family: var(--fontFamily_Outfit_sans-serif);
line-height: var(--lineHeight-1);
}

.h1 {
color: var(--white);
font-size: var(--fs-2);
font-weight: var(--weight-medium);
letter-spacing: var(--letter-spacing-3);
margin-block: 20px;
}

.h2 { font-size: var(--fs-3); }

.h3 { font-size: var(--fs-9); }

.h4 {
font-size: var(--fs-9);
color: var(--charcoal);
font-weight: var(--weight-semiBold);
}

.section-subtitle {
font-size: var(--fs-7);
color: var(--mantis);
font-weight: var(--weight-semiBold);
}

.feature .section-title,
.product .section-title, 
.latest-news .section-title {
text-align: center;
font-weight: var(--weight-semiBold);
color: var(--charcoal);
letter-spacing: var(--letter-spacing-4);
}

.section-text {
margin-block: 10px 20px;
text-align: center;
line-height: var(--lineHeight-3);
}

.btn {
padding: 2px 15px;
background-color: var(--mantis);
color: var(--white);
font-weight: var(--weight-bold);
font-size: var(--fs-12);
border-radius: var(--radius-1);
}

.img-holder {
aspect-ratio: var(--width) / var(--height);
overflow: hidden;
background-color: var(--white);
}

.img-cover {
height: 100%;
width: 100%;
object-fit: cover;
}

.highlited-text {
color: var(--mantis);
display: inline;
}









/*-----------------------------------*\
#HEADER
\*-----------------------------------*/

.header {
position: fixed;
top: 0;
left: 0;
width: 100%;
background-color: var(--white);
z-index: 8;
}

.header.change-bg { background-color: var(--platinum); }

.header .container {
padding: 10px 20px;
display: flex;
justify-content: space-between;
align-items: center;
transition: var(--transition-1);
}

.logo-light { display: none; }

.navbar {
display: none;
position: fixed;
top: 76px;
left: 0;
right: 0;
width: 100%;
height: 100vh;
background-color: var(--platinum);
padding: 45px 15px;
opacity: 0;
z-index: 10;
}

.navbar.active {
display: block;
opacity: 1;
}

.navbar-link {
font-size: var(--fs-11);
font-weight: var(--weight-medium);
color: var(--battleship-gray);
padding: 12px;
padding-inline-start: 0;
border-block-end: 1.2px solid var(--border-antiflas-white);
}

.header .btn { display: none; }

.nav-open-btn {
height: 35px;
width: 35px;
background: var(--mantis);
display: grid;
place-content: center;
align-self: center;
gap: 3px;
cursor: pointer;
}

.nav-open-btn:is(:hover, :focus-visible) { background-color: var(--white); }

.nav-open-btn .span {
height: 3px;
width: 18px;
background: var(--antiflas-white);
}

.nav-open-btn:is(:hover, :focus-visible) .span { background-color: var(--black); }






/*-----------------------------------*\
#HERO
\*-----------------------------------*/

.section-subtitle {
font-size: var(--fs-7);
color: var(--mantis);
}

.home {
background-position: center;
background-size: cover;
background-repeat: no-repeat;
overflow: hidden;
height: 100vh;
}

.home .container { padding-block-start: 160px; }

.home .section-text {
color: var(--white);
font-size: var(--fs-9);
letter-spacing: var(--letter-spacing-2);
line-height: 2;
min-width: 200px;
text-align: left;
}







/*-----------------------------------*\
#FEATURE
\*-----------------------------------*/

.feature-list {
display: grid;
padding-block-start: 20px;
}

.feature-card {
display: flex;
gap: 15px;
margin-block-end: 20px;
}

.icon-box {
background-color: var(--mantis);
color: var(--white);
font-size: var(--fs-5);
padding: 10px;
height: 54px;
border-radius: var(--radius-2);
margin-block-start: -5px;
}

.feature-card .card-title { line-height: var(--lineHeight-2); }

.feature-card .span {
margin-block-start: 10px;
font-size: var(--fs-11);
line-height: var(--lineHeight-3);
}

.feature-card-right { text-align: right; }









/*-----------------------------------*\
#OFFER
\*-----------------------------------*/

.about {
background-position: center;
background-repeat: no-repeat;
background-size: cover;
}

.about .section-title {
color: var(--white);
font-weight: var(--weight-semiBold);
}

.about .section-text {
text-align: left;
color: var(--white);
margin-block-start: 58px;
}

.about-list {
display: grid;
gap: 30px;
margin-block-end: 25px;
}

.about-item {
background-color: var(--white-alpha-70);
color: var(--white);
padding: 30px 20px 20px 30px;
text-align: center;
}

.about-card-title {
font-size: var(--fs-4);
font-weight: var(--weight-medium);
color: var(--mantis);
margin-block-end: 10px;
}

.about-item .card-subtitle { font-weight: var(--weight-medium); }







/*-----------------------------------*\
#PRODUCT
\*-----------------------------------*/

.card-item .icon { width: 17px; }

.vehicle-list {
display: flex;
align-items: stretch;
gap: 30px;
scroll-snap-align: center;
scroll-snap-type: inline mandatory;
overflow-x: auto;
padding-block-end: 20px;
}

.vehicle-list::-webkit-scrollbar { height: 3px; }

.vehicle-list::-webkit-scrollbar-track { background-color: var(--silver); }

.vehicle-list::-webkit-scrollbar-thumb { background-color: var(--forest-green); }

.vehicle-item { min-width: 100%; }

.vehicle-card {
padding: 10px;
border: 1px solid var(--platinum);
height: 100%;
}

.vehicle-card,
.vehicle-card .card-banner { border-radius: var(--radius-1); }

.vehicle-card-content { padding: 20px; }

:is(.title-wrapper, .card-list, .card-item, .card-data) {
display: flex;
justify-content: space-between;
align-items: center;
gap: 5px;
}

.vehicle-card-content .span { font-size: var(--fs-12); }

.card-item .span {
font-size: var(--fs-12);
font-weight: var(--weight-bold);
color: var(--black);
}

.title-wrapper > div {
display: flex;
align-items: center;
gap: 3px;
}

.card-list {
flex-wrap: wrap;
margin-block: 10px;
padding-block-end: 15px;
border-block-end: 1px solid var(--platinum); 
}

.card-title { font-size: var(--fs-8); }

.rate {
font-size: var(--fs-6);
font-weight: var(--weight-bold);
color: var(--black);
}








/*-----------------------------------*\
#BLOG
\*-----------------------------------*/

.news-list {
display: grid;
gap: 30px;
padding-block-start: 20px;
}

.news-card {
position: relative;
border-radius: var(--radius-2);
overflow: hidden;
}

.card-badge {
position: absolute;
top: 20px;
left: 20px;
background-color: var(--mantis);
color: var(--white);
padding: 8px;
}

.badge-title {
font-size: var(--fs-5);
font-weight: var(--weight-semiBold);
line-height: var(--lineHeight-1);
}

.badge-subtitle {
font-size: var(--fs-13);
letter-spacing: var(--letter-spacing-5);
text-align: center;
}

.card-content-box {
position: relative;
background-color: var(--white);
padding: 30px 30px 0;
margin: -40px 20px;
margin-block-end: 0;
z-index: 1;
}

.news-card .card-title {
font-size: var(--fs-7);
color: var(--raisin-black);
margin-block-end: 10px;
line-height: var(--lineHeight-4);
}

.news-card .span { line-height: var(--lineHeight-3); }

.news-card .btn {
padding: 9px 25px;
background-color: var(--mantis);
color: var(--white);
font-size: var(--fs-12);
font-weight: var(--weight-bold);
margin-block-start: 20px;
border-radius: var(--radius-3);
cursor: pointer;
}







/*-----------------------------------*\
#FOOTER
\*-----------------------------------*/

.footer {
background-color: var(--night);
color: var(--white);
}

.footer-top .container { padding: 80px 30px 60px; }

.footer-title {
font-size: var(--fs-8);
color: var(--white);
margin-block-end: 20px;
}

.footer-text {
font-size: var(--fs-11);
line-height: var(--lineHeight-3);
margin-block-end: 20px;
}

.footer-list {
margin-block: 60px;
display: grid;
gap: 10px;
}

.footer-link {
display: flex;
align-items: flex-start;
gap: 10px;
transition: var(--transition-3);
}

.footer-link ion-icon {
color: var(--forest-green);
margin-block-start: 3px;
}

.hover-shine:is(:hover, :focus-visible) { color: var(--forest-green); }

.footer-social-wrapper {
display: flex;
justify-content: flex-start;
align-items: center;
gap: 10px;
}

.social-link {
padding: 9px;
background-color: var(--white);
color: var(--mantis);
border-radius: var(--radius-circle);
}

.footer-bottom-link { font-weight: var(--weight-medium); }

.copyright { font-weight: var(--weight-regular); }

.footer-bottom-link {
transition: var(--transition-3);
display: flex;
flex-wrap: wrap;
align-items: center;
justify-content: space-between;
gap: 10px;
font-size: var(--fs-11);
line-height: 1.7;
}

.footer-bottom {
border-block-start: 1px solid var(--jet);
padding: 20px 30px;
}

.footer-bottom-next-list {
display: flex;
gap: 10px;
}







/*-----------------------------------*\
#RESPONSIVE
\*-----------------------------------*/

/**
* responsive for larger that 575px screen
*/

@media (min-width: 575px) {

/**
* CUSTOM PROPERTY
*/

:root {

/**
    * section padding
    */

--section-padding-inline: 30px;

}

/**
* REUSED STYLE
*/

.section .container {
margin-inline: auto;
max-width: 545px;
}


/**
* HOME
*/

.home .container { padding-block-start: 215px; }


/**
* ABOUT & NEWS
*/

.about-list { grid-template-columns: 1fr 1fr; }

.latest-news .container { padding-block-end: 110px; }


/**
* FOOTER
*/

.footer .container {
max-width: 545px;
margin-inline: auto;
}

.footer-bottom { padding: 20px 28px; }


}





/**
* responsive for larger that 765px screen
*/

@media (min-width: 765px) {


/**
* REUSED STYLE
*/

.section .container { max-width: 765px; }


/**
* HOME & ABOUT
*/

.home .container { padding-block-start: 250px; }

.about-list { grid-template-columns: repeat(4, 1fr); }


/**
* PRODUCT
*/

.vehicle-list::-webkit-scrollbar { display: none; }

.vehicle-item { min-width: calc(100% - 52.3%); }


/**
* FOOTER
*/

.footer .container { max-width: 765px; }

.footer-bottom { padding-inline: 28px; }

.footer-bottom-list {
display: flex;
justify-content: space-between;
align-items: center;
}

}





/**
* responsive for larger that 1000px screen
*/

@media (min-width: 1000px) {

/**
* REUSED STYLE
*/

.section .container { max-width: 1000px; }

.feature .section-text,
.product .section-text,
.latest-news .section {
max-width: 450px;
margin-inline: auto;
}


/**
* HEADER
*/

.header {
position: absolute;
top: 0;
left: 0;
background-color: transparent;
}

.header.active {
position: fixed;
top: 0;
left: 0;
background-color: var(--white);
transition: var(--transition-1);
animation: fadeInDown 1s ease-in-out;
}

@keyframes fadeInDown {
0% { transform: translateY(-100%); }
100% { transform: translateY(0); }
}

.header.active.header .container { padding: 8px 40px; }

.header.active .logo-light { display: none; }

.header.active .logo-dark { display: block; }

.header .container { padding: 20px 40px; }

.logo-light { display: block; }

.logo-dark { display: none; }

.navbar,
.navbar-link { all: unset; }

.navbar-list {
display: flex;
align-items: center;
gap: 40px;
}

.navbar-link {
color: var(--white);
font-size: var(--fs-11);
font-weight: var(--weight-medium);
cursor: pointer;
}

.header.active .navbar-link { color: var(--raisin-black); }

.nav-open-btn { display: none; }

.header .btn {
display: block;
padding: 8px 30px;
font-family: var(--fontFamily_Outfit_sans-serif);
border-radius: var(--radius-3);
}


/**
* HOME & FEATURE
*/

.home .container {
display: grid;
grid-template-columns: 1fr 1fr;
}

.feature-list {
grid-template-columns: 0.5fr 1fr 0.5fr;
align-items: center;
gap: 20px;
}

.feature-banner {
width: 456px;
height: 216px;
}



/**
* ABOUT & PRODUCT
*/

.about-content {
display: grid;
grid-template-columns: 1fr 1fr;
margin-block-end: 60px;
}

.about .section-text { margin: 0; }

.vehicle-item { min-width: calc(100% - 68.8%); }

.product .section-text { margin-block-end: 40px; }


/**
* NEWS & FOOTER
*/

.news-list { grid-template-columns: repeat(3, 1fr); }

.footer .container {
max-width: 1000px;
}

.footer-top .container {
display: grid;
grid-template-columns: repeat(4, 1fr);
align-items: flex-start;
gap: 30px;
}

.footer-list {
margin-block: unset;
}

.footer-bottom-list {
display: flex;
justify-content: space-between;
}

}





/**
* responsive for larger that 1000px screen
*/

@media (min-width: 1200px) {

/**
* REUSED SYTLE
*/

.section .container { max-width: 1250px; }


/**
* FEATURE
*/

.feature-list { grid-template-columns: 0.4fr 1fr 0.4fr; }

.feature-banner {
width: 635px;
height: auto;
}


/**
* FOOTER
*/

.footer .container {
max-width: 1250px;
}

}





/**
* responsive for larger that 1400px screen
*/

@media (min-width: 1400px) {

/**
* REUSED STYLE
*/

.section .container { max-width: 1300px; }

.header .container {
max-width: 1300px;
margin-inline: auto;
}

.footer .container { max-width: 1300px; }

}
</style>
<!-- 
- primary meta tags
-->

<title>Rentaly - Multipurpose Vehicle Car Rental HTML Template</title>
<meta name="title" content="Rentaly - Multipurpose Vehicle Car Rental HTML Template">
<meta name="description" content="this is Multipurpose Vehicle Car Html Template made by DuoDevs">

<!-- 
- faviocn
-->
<link rel="shortcut icon" href="./favicon.png" type="image/svg+xml">

<!-- 
- google font link
-->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Oswald&family=Outfit:wght@400;500;600;800&display=swap"
rel="stylesheet">

<!-- 
- preload images
-->
<link rel="preload" as="images" href="./assets/images/hero-bg.jpg">

</head>

<body>





<!-- 
- HEADER
-->

<header class="header" data-header>
<div class="container">

    <a href="#" class="logo-light">
    <img src="./assets/images/logo-light.png" width="156" height="56" alt="logo" class="img">
    </a>

    <a href="#" class="logo-dark">
    <img src="./assets/images/logo.png" width="156" height="56" alt="logo" class="img">
    </a>

    <nav class="navbar" data-navbar>
    <ul class="navbar-list">

        <li class="navbar-item">
        <a href="#" class="navbar-link">Home</a>
        </li>

        <li class="navbar-item">
        <a href="#" class="navbar-link">Cars</a>
        </li>

        <li class="navbar-item">
        <a href="#" class="navbar-link">Booking</a>
        </li>

        <li class="navbar-item">
        <a href="#" class="navbar-link">My Account</a>
        </li>

        <li class="navbar-item">
        <a href="#" class="navbar-link">Pages</a>
        </li>

        <li class="navbar-item">
        <a href="#" class="navbar-link">News</a>
        </li>

        <li class="navbar-item">
        <a href="#" class="navbar-link">Elements</a>
        </li>

    </ul>
    </nav>

    <div class="nav-open-btn" data-nav-toggler>
    <span class="span"></span>
    <span class="span"></span>
    <span class="span"></span>
    </div>

    <button class="btn">
    <span class="span">Sign In</span>
    </button>

</div>
</header>





<!-- 
- HERO
-->

<section class="section home" style="background-image: url(./assets/images/hero-bg.jpg)">
<div class="container">

    <div class="hero-content">
    <p class="section-subtitle">Fast and Easy Way to Rent a Car</p>

    <h1 class="h1 section-title">Explore the world with comfortable car</h1>

    <p class="section-text">
        Eiusmod sunt occaecat pariatur ullamco eu cupidatat elit aliqua ut duis minim sed nulla est mollit in proident
        dolor id commodo officia consectetur nisi.
    </p>
    </div>

    <div></div>

</div>
</section>





<!-- 
- FEATURE
-->

<section class="section feature">
<div class="container">

    <h2 class="h2 section-title">Our Features</h2>

    <span class="span section-text">
    Dolor esse sint officia est voluptate et qui deserunt et est eiusmod cillum mollit sunt nulla cillum sit ut
    culpa ullamco.
    </span>

    <ul class="feature-list">

    <div>
        <li class="feature-item">
        <div class="feature-card">

            <div class="icon-box">
            <ion-icon name="car-sport" aria-hidden="true"></ion-icon>
            </div>

            <div class="feature-card-content">
            <h4 class="h4 card-title">First class services</h4>

            <span class="span">
                Est dolore ut laboris eu enim eu veniam nostrud esse laborum duis consequat nostrud id
            </span>

            </div>

        </div>
        </li>

        <li class="feature-item">
        <div class="feature-card">

            <div class="icon-box">
            <ion-icon name="construct" aria-hidden="true"></ion-icon>
            </div>

            <div class="feature-card-content">
            <h4 class="h4 card-title">24/7 road assistance</h4>

            <span class="span">
                Est dolore ut laboris eu enim eu veniam nostrud esse laborum duis consequat nostrud id
            </span>
            </div>

        </div>
        </li>
    </div>

    <li class="feature-item">
        <figure class="feature-banner img-holder" style="--width: 1228; --height: 580;">
        <img src="./assets/images/feature-banner.png" alt="feature-banner" class="img-cover">
        </figure>
    </li>

    <div>
        <li class="feature-item">
        <div class="feature-card feature-card-right">

            <div class="feature-card-content">
            <h4 class="h4 card-title">Quality at Minimum Expense</h4>

            <span class="span">
                Est dolore ut laboris eu enim eu veniam nostrud esse laborum duis consequat nostrud id
            </span>
            </div>

            <div class="icon-box">
            <ion-icon name="pricetag" aria-hidden="true"></ion-icon>
            </div>

        </div>
        </li>

        <li class="feature-item">
        <div class="feature-card feature-card-right">

            <div class="feature-card-content">
            <h4 class="h4 card-title">Free Pick-Up & Drop-Off</h4>

            <span class="span">
                Est dolore ut laboris eu enim eu veniam nostrud esse laborum duis consequat nostrud id
            </span>
            </div>

            <div class="icon-box">
            <ion-icon name="earth" aria-hidden="true"></ion-icon>
            </div>

        </div>
        </li>
    </div>

    </ul>

</div>
</section>





<!-- 
- ABOUT
-->

<section class="section about" style="background-image: url(./assets/images/offer-bg.jpg)">
<div class="container">

    <div class="about-content">
    <h2 class="h2 section-title">We offer customers a wide range of
        <span class="highlited-text">commercial cars</span> and

        <span class="highlited-text">luxury cars</span> for any occasion.
    </h2>

    <p class="section-text">
        Lorem ipsum non aliquip esse do eu ad amet laboris do labore reprehenderit mollit exercitation cillum irure
        fugiat magna laboris aliquip adipisicing consectetur officia dolor minim ea enim amet in ut non non excepteur
        anim magna dolor nostrud commodo qui irure deserunt adipisicing nisi ex nostrud sunt officia in aliquip velit
        anim id aliqua qui do sed non ad qui sed in eu in aliqua sunt pariatur occaecat in ullamco deserunt dolor
        consectetur laborum non duis occaecat nulla ut sed qui sunt id ex sint sed eu excepteur minim nulla minim
        excepteur exercitation.
    </p>
    </div>

    <ul class="about-list">

    <li class="about-item">
        <h3 class="h3 about-card-title">15425</h3>

        <span class="card-subtitle">Hours of Work</span>
    </li>

    <li class="about-item">
        <h3 class="h3 about-card-title">8745</h3>

        <span class="card-subtitle">Clients Supported</span>
    </li>

    <li class="about-item">
        <h3 class="h3 about-card-title">235</h3>

        <span class="card-subtitle">Awards Winning</span>
    </li>

    <li class="about-item">
        <h3 class="h3 about-card-title">15</h3>

        <span class="card-subtitle">Years Experience</span>
    </li>

    </ul>

</div>
</section>





<!-- 
- PRODUCT
-->

<section class="section product">
<div class="container">

    <h2 class="h2 section-title">Our Vehicle Fleet</h2>

    <span class="span section-text">
    Sit labore et officia eiusmod tempor officia eiusmod dolor exercitation nulla dolore ut id velit et ut anim.
    </span>

    <ul class="vehicle-list">

    <li class="vehicle-item">
        <div class="vehicle-card">

        <figure class="card-banner img-holder" style="--width: 1920; --height: 1080;">
            <img src="./assets/images/jeep-renegade.jpg" width="1920" height="1080" loading="lazy" alt="car"
            class="img-cover">
        </figure>

        <div class="vehicle-card-content">

            <div class="title-wrapper">

            <h4 class="h4 card-title">Jeep Renegade</h4>

            <div>
                <ion-icon name="heart" aria-hidden="true"></ion-icon>

                <span class="span">74</span>
            </div>

            </div>

            <ul class="card-list slider-list">
            <li class="card-item">
                <img src="./assets/images/1.svg" alt="icon" class="icon">

                <span class="span">5</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/2.svg" alt="icon" class="icon">

                <span class="span">2</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/3.svg" alt="icon" class="icon">

                <span class="span">4</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/4.svg" alt="icon" class="icon">

                <span class="span">SUV</span>
            </li>
            </ul>

            <div class="card-data">

            <div class="card-price">
                <span class="span">Daily rate from</span>

                <span class="rate">$265</span>
            </div>

            <button class="btn">Rent Now</button>

            </div>

        </div>

        </div>
    </li>

    <li class="vehicle-item">
        <div class="vehicle-card">

        <figure class="card-banner img-holder" style="--width: 1920; --height: 1080;">
            <img src="./assets/images/bmw-m5.jpg" width="1920" height="1080" loading="lazy" alt="car"
            class="img-cover">
        </figure>

        <div class="vehicle-card-content">

            <div class="title-wrapper">

            <h4 class="h4 card-title">BMW M2</h4>

            <ion-icon name="heart" aria-hidden="true"></ion-icon>

            <span class="span">36</span>

            </div>

            <ul class="card-list slider-list">
            <li class="card-item">
                <img src="./assets/images/1.svg" alt="icon" class="icon">

                <span class="span">5</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/2.svg" alt="icon" class="icon">

                <span class="span">2</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/3.svg" alt="icon" class="icon">

                <span class="span">4</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/4.svg" alt="icon" class="icon">

                <span class="span">Sedan</span>
            </li>
            </ul>

            <div class="card-data">

            <div class="card-price">
                <span class="span">Daily rate from</span>

                <span class="ret">$244</span>
            </div>

            <button class="btn">Rent Now</button>

            </div>

        </div>

        </div>
    </li>

    <li class="vehicle-item">
        <div class="vehicle-card">

        <figure class="card-banner img-holder" style="--width: 1920; --height: 1080;">
            <img src="./assets/images/ferrari-enzo.jpg" width="1920" height="1080" loading="lazy" alt="car"
            class="img-cover">
        </figure>

        <div class="vehicle-card-content">

            <div class="title-wrapper">

            <h4 class="h4 card-title">Ferarri Enzo</h4>

            <ion-icon name="heart" aria-hidden="true"></ion-icon>

            <span class="span">85</span>

            </div>

            <ul class="card-list slider-list">
            <li class="card-item">
                <img src="./assets/images/1.svg" alt="icon" class="icon">

                <span class="span">5</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/2.svg" alt="icon" class="icon">

                <span class="span">2</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/3.svg" alt="icon" class="icon">

                <span class="span">4</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/4.svg" alt="icon" class="icon">

                <span class="span">Exotic Car</span>
            </li>
            </ul>

            <div class="card-data">

            <div class="card-price">
                <span class="span">Daily rate from</span>

                <span class="ret">$244</span>
            </div>

            <button class="btn">Rent Now</button>

            </div>

        </div>

        </div>
    </li>

    <li class="vehicle-item">
        <div class="vehicle-card">

        <figure class="card-banner img-holder" style="--width: 1920; --height: 1080;">
            <img src="./assets/images/ford-raptor.jpg" width="1920" height="1080" loading="lazy" alt="car"
            class="img-cover">
        </figure>

        <div class="vehicle-card-content">

            <div class="title-wrapper">

            <h4 class="h4 card-title">Ford Raptor</h4>

            <ion-icon name="heart" aria-hidden="true"></ion-icon>

            <span class="span">59</span>

            </div>

            <ul class="card-list slider-list">
            <li class="card-item">
                <img src="./assets/images/1.svg" alt="icon" class="icon">

                <span class="span">5</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/2.svg" alt="icon" class="icon">

                <span class="span">2</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/3.svg" alt="icon" class="icon">

                <span class="span">4</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/4.svg" alt="icon" class="icon">

                <span class="span">Pickup Truck</span>
            </li>
            </ul>

            <div class="card-data">

            <div class="card-price">
                <span class="span">Daily rate from</span>

                <span class="ret">$167</span>
            </div>

            <button class="btn">Rent Now</button>

            </div>

        </div>

        </div>
    </li>

    <li class="vehicle-item">
        <div class="vehicle-card">

        <figure class="card-banner img-holder" style="--width: 1920; --height: 1080;">
            <img src="./assets/images/mini-cooper.jpg" width="1920" height="1080" loading="lazy" alt="car"
            class="img-cover">
        </figure>

        <div class="vehicle-card-content">

            <div class="title-wrapper">

            <h4 class="h4 card-title">Mini Cooper</h4>

            <ion-icon name="heart" aria-hidden="true"></ion-icon>

            <span class="span">19</span>

            </div>

            <ul class="card-list slider-list">
            <li class="card-item">
                <img src="./assets/images/1.svg" alt="icon" class="icon">

                <span class="span">5</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/2.svg" alt="icon" class="icon">

                <span class="span">2</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/3.svg" alt="icon" class="icon">

                <span class="span">4</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/4.svg" alt="icon" class="icon">

                <span class="span">Hatchback</span>
            </li>
            </ul>

            <div class="card-data">

            <div class="card-price">
                <span class="span">Daily rate from</span>

                <span class="ret">$147</span>
            </div>

            <button class="btn">Rent Now</button>

            </div>

        </div>

        </div>
    </li>

    <li class="vehicle-item">
        <div class="vehicle-card">

        <figure class="card-banner img-holder" style="--width: 1920; --height: 1080;">
            <img src="./assets/images/vw-polo.jpg" width="1920" height="1080" loading="lazy" alt="car"
            class="img-cover">
        </figure>

        <div class="vehicle-card-content">

            <div class="title-wrapper">

            <h4 class="h4 card-title">VW Polo</h4>

            <ion-icon name="heart" aria-hidden="true"></ion-icon>

            <span class="span">79</span>

            </div>

            <ul class="card-list slider-list">
            <li class="card-item">
                <img src="./assets/images/1.svg" alt="icon" class="icon">

                <span class="span">5</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/2.svg" alt="icon" class="icon">

                <span class="span">2</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/3.svg" alt="icon" class="icon">

                <span class="span">4</span>
            </li>

            <li class="card-item">
                <img src="./assets/images/4.svg" alt="icon" class="icon">

                <span class="span">Hatchback</span>
            </li>
            </ul>

            <div class="card-data">

            <div class="card-price">
                <span class="span">Daily rate from</span>

                <span class="ret">$106</span>
            </div>

            <button class="btn">Rent Now</button>

            </div>

        </div>

        </div>
    </li>

    </ul>

</div>
</section>




<!-- 
- LATEST NEWS
-->

<section class="section latest-news">
<div class="container">

    <h2 class="h2 section-title">Latest News</h2>

    <span class="span section-text">
    Sit labore et officia eiusmod tempor officia eiusmod dolor exercitation nulla dolore ut id velit et ut anim.
    </span>

    <ul class="news-list">
    <li class="news-item">

        <div class="news-card">

        <div class="card-banner-box">
            <figure class="card-banner img-holder" style="--width: 600; --height: 400;">
            <img src="./assets/images/blog-1.jpg" width="600" height="400" loading="lazy" alt="blog-banner"
                class="img-cover">
            </figure>

            <div class="card-badge">
            <span class="badge-title">10</span>

            <p class="badge-subtitle">MAR</p>
            </div>

        </div>

        <div class="card-content-box">

            <h4 class="h4 card-title">Enjoy Best Travel Experience</h4>

            <span class="span">
            Dolore officia sint incididunt non excepteur ea mollit commodo ut enim reprehenderit cupidatat labore
            ad laborum consectetur.
            </span>

            <button class="btn">Read More</button>

        </div>
        </div>

    </li>

    <li class="news-item">

        <div class="news-card">

        <div class="card-banner-box">
            <figure class="card-banner img-holder" style="--width: 600; --height: 400;">
            <img src="./assets/images/blog-2.jpg" width="600" height="400" loading="lazy" alt="blog-banner"
                class="img-cover">
            </figure>

            <div class="card-badge">
            <span class="badge-title">12</span>

            <p class="badge-subtitle">MAR</p>
            </div>
        </div>

        <div class="card-content-box">

            <h4 class="h4 card-title">The Future of Car Rent</h4>

            <span class="span">
            Dolore officia sint incididunt non excepteur ea mollit commodo ut enim reprehenderit cupidatat labore
            ad laborum consectetur.
            </span>

            <button class="btn">Read More</button>

        </div>
        </div>

    </li>

    <li class="news-item">

        <div class="news-card">

        <div class="card-banner-box">
            <figure class="card-banner img-holder" style="--width: 600; --height: 400;">
            <img src="./assets/images/blog-3.jpg" width="600" height="400" loading="lazy" alt="blog-banner"
                class="img-cover">
            </figure>

            <div class="card-badge">
            <span class="badge-title">14</span>

            <p class="badge-subtitle">MAR</p>
            </div>
        </div>

        <div class="card-content-box">

            <h4 class="h4 card-title">Holiday Tips For Backpacker</h4>

            <span class="span">
            Dolore officia sint incididunt non excepteur ea mollit commodo ut enim reprehenderit cupidatat labore
            ad laborum consectetur.
            </span>

            <button class="btn">Read More</button>

        </div>
        </div>

    </li>
    </ul>

</div>
</section>





<!-- 
- FOOTER
-->

<footer class="footer">
<div class="container">

    <div class="footer-top">
    <div class="container">

        <ul class="footer-brand">
        <li class="footer-brand-item">
            <h4 class="h4 footer-title">About Rentaly</h4>

            <p class="footer-text">
            In tempor magna non ut labore sunt et in adipisicing do in proident veniam officia deserunt mollit velit
            aliquip sint fugiat reprehenderit sint anim pariatur deserunt id in ut non.
            </p>
        </li>
        </ul>

        <ul class="footer-list">

        <li class="footer-item">

            <h4 class="h4 footer-title">Contact Info</h4>

            <a href="#" class="footer-link">
            <ion-icon name="location" aria-hidden="true"></ion-icon>

            <span class="span">08 W 36th St, New York, NY 10001</span>
            </a>

        </li>

        <li class="footer-item">

            <a href="#" class="footer-link">
            <ion-icon name="call" name="location" aria-hidden="true"></ion-icon>

            <span class="span">+1 333 9296</span>
            </a>

        </li>

        <li class="footer-item">

            <a href="#" class="footer-link">
            <ion-icon name="mail-outline" name="location" aria-hidden="true"></ion-icon>

            <span class="span hover-shine">contact@example.com</span>
            </a>

        </li>

        <li class="footer-item">

            <a href="#" class="footer-link">
            <ion-icon name="document-outline" name="location" aria-hidden="true"></ion-icon>

            <span class="span hover-shine">Download Brochure</span>
            </a>

        </li>

        </ul>

        <ul class="footer-list">

        <h4 class="h4 footer-title">Quick Links</h4>

        <li class="footer-item">
            <a href="#" class="footer-link hover-shine">About</a>
        </li>

        <li class="footer-item">
            <a href="#" class="footer-link hover-shine">Blog</a>
        </li>

        <li class="footer-item">
            <a href="#" class="footer-link hover-shine">Careers</a>
        </li>

        <li class="footer-item">
            <a href="#" class="footer-link hover-shine">News</a>
        </li>

        <li class="footer-item">
            <a href="#" class="footer-link hover-shine">Partners</a>
        </li>

        </ul>

        <ul class="social-list">

        <h4 class="h4 footer-title">Social Network</h4>

        <div class="footer-social-wrapper">

            <li class="social-item">
            <a href="#" class="social-link">
                <ion-icon name="logo-facebook" aria-hidden="true"></ion-icon>
            </a>
            </li>

            <li class="social-item">
            <a href="#" class="social-link">
                <ion-icon name="logo-twitter" aria-hidden="true"></ion-icon>
            </a>
            </li>

            <li class="social-item">
            <a href="#" class="social-link">
                <ion-icon name="logo-linkedin" aria-hidden="true"></ion-icon>
            </a>
            </li>

            <li class="social-item">
            <a href="#" class="social-link">
                <ion-icon name="logo-pinterest" aria-hidden="true"></ion-icon>
            </a>
            </li>

            <li class="social-item">
            <a href="#" class="social-link">
                <ion-icon name="logo-rss" aria-hidden="true"></ion-icon>
            </a>
            </li>

        </div>

        </ul>

    </div>
    </div>

    <div class="footer-bottom">

    <a href="#" class="copyright-text"></a>

    <ul class="footer-bottom-list">

        <li class="footer-bottom-item">
        <a href="#" class="footer-bottom-link hover-shine">
            <span class="span copyright">Copyright 2023 - Rentaly by DuoDevs</span>
        </a>
        </li>

        <div class="footer-bottom-next-list">

        <li class="footer-bottom-item">
            <a href="#" class="footer-bottom-link hover-shine">
            <span class="span">Terms & Conditions</span>
            </a>
        </li>

        <li class="footer-bottom-item">
            <a href="#" class="footer-bottom-link hover-shine">
            <span class="span">Privacy Policy</span>
            </a>
        </li>

        </div>


    </ul>

    </div>

</div>
</footer>







<!-- 
- custom js link
-->
<script src="{{ asset('assets/js/script.js') }}"></script>


<!-- 
- ionicon link
-->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>

</html>