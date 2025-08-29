<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>About Section</title>
     <style>
          * {
               scrollbar-width: thin;
          }

          :root {
               --primary: #77ff16;
               --secondary: #222;
               --background: #f9f9f9;
          }

          .about-section {
               display: flex;
               align-items: center;
               padding: 40px;
               gap: 2rem;
               position: relative;

               background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="sophisticated" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M0 0 L100 0 L100 100 L0 100 Z" fill="none" stroke="%23e8e8e8" stroke-width="0.5" opacity="0.8"/><path d="M10 0 L10 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M20 0 L20 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M30 0 L30 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M40 0 L40 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M50 0 L50 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M60 0 L60 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M70 0 L70 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M80 0 L80 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M90 0 L90 100" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 10 L100 10" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 20 L100 20" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 30 L100 30" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 40 L100 40" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 50 L100 50" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 60 L100 60" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 70 L100 70" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 80 L100 80" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/><path d="M0 90 L100 90" stroke="%23e8e8e8" stroke-width="0.4" opacity="0.6"/></pattern></defs><rect width="100" height="100" fill="url(%23sophisticated)"/></svg>');
          }

          .about-text,
          .about-image {
               flex: 1;
          }

          .about-image img {
               width: 100%;
               box-shadow: 10px 10px 5px green;
               border: solid 1px var(--primary);
               padding: 10px;
               border-radius: 10px;
               /* transition: transform 1.3s ease; */
               /* smooth hover */
          }

          .about-image img:hover {
               background-color: rgb(119, 255, 22);
               /* transform: scale(1.05); */
               /* zoom effect */
          }

          .about-text h1 {
               position: relative;
               /* parent reference for pseudo-elements */
               display: inline-block;
               padding: 5px 0;
          }

          /* ::before example  a decorative bar above the heading */
          .about-text h1::before {
               content: "";
               /* required to display */
               position: absolute;
               top: -10px;
               left: 0;
               width: 30px;
               height: 3px;
               background: var(--secondary);
          }

          /* ::after example  animated underline effect */
          .about-text h1::after {
               content: "";
               /* invisible element created */
               position: absolute;
               left: 0;
               bottom: -5px;
               /* sits slightly below the text */
               width: 0;
               /* starts hidden */
               height: 3px;
               background: var(--primary);
               transition: width 0.3s ease;
               /* smooth animation */
          }

          /* On hover, the underline expands */
          .about-text h1:hover::after {
               width: 100%;
          }

          /* scroll bar */
          /* pseudo classes */
          /* position - sticky , relative , absolute */
          /* relative makes the parent a reference box. */
          /* absolute positions the pseudo-element inside that reference. */
          /* sticky toggles between relative and fixed, depending on scroll position. */


     </style>
</head>

<body>

     <div class="about-section">
          <div class="about-text">
               <h1>About GoPrimeHost</h1>
               <p>GoPrimeHost is a software design company that creates digital solutions for businesses in Kenya. We
                    help companies grow online through web design, software development, and digital marketing.</p>
               <p>Our team delivers quality solutions that drive real results. We work closely with clients to
                    understand their needs and exceed expectations.</p>
          </div>
          <div class="about-image">
               <img src="assets/img/about.avif" alt="About GoPrimeHost">
          </div>
     </div>

     <div class="about-section">
          <div class="about-image">
               <img src="assets/img/about.avif" alt="About GoPrimeHost">
          </div>
          <div class="about-text">
               <h1>About GoPrimeHost</h1>
               <p>GoPrimeHost is a software design company that creates digital solutions for businesses in Kenya. We
                    help companies grow online through web design, software development, and digital marketing.</p>
               <p>Our team delivers quality solutions that drive real results. We work closely with clients to
                    understand their needs and exceed expectations.</p>
          </div>
     </div>

</body>

</html>