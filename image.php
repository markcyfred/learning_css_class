<!DOCTYPE html>
<html>

<head>
     <meta charset="UTF-8">
     <title>Display & Flexbox Examples</title>
     <style>
          body {
               font-family: Arial, sans-serif;
          }

          h2 {
               margin-top: 40px;
               color: darkblue;
          }
     </style>
</head>

<body>

     <!-- 1. BLOCK -->
     <h2>1. Block Display (Default)</h2>
     <style>
          .block-demo .herobox {
               width: 200px;
               border: solid 1px green;
               margin: 10px;
          }

          .block-demo img {
               width: 200px;
          }
     </style>
     <div class="block-demo">
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Block 1</h3>
               <p>Paragraph</p>
          </div>
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Block 2</h3>
               <p>Paragraph</p>
          </div>
     </div>

     <!-- 2. INLINE-BLOCK -->
     <h2>2. Inline-block Display</h2>
     <style>
          .inline-demo .herobox {
               display: inline-block;
               width: 200px;
               border: solid 1px blue;
               margin: 10px;
               vertical-align: top;
          }

          .inline-demo img {
               width: 200px;
          }
     </style>
     <div class="inline-demo">
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Inline 1</h3>
          </div>
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Inline 2</h3>
          </div>
     </div>

     <!-- 3. FLEX -->
     <h2>3. Flexbox Display</h2>
     <style>
          .flex-demo {
               display: flex;
               justify-content: space-around;
          }

          .flex-demo .herobox {
               width: 200px;
               border: solid 1px red;
               margin: 10px;
          }

          .flex-demo img {
               width: 200px;
          }
     </style>
     <div class="flex-demo">
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Flex 1</h3>
          </div>
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Flex 2</h3>
          </div>
     </div>

     <!-- 4. GRID -->
     <h2>4. Grid Display</h2>
     <style>
          .grid-demo {
               display: grid;
               grid-template-columns: repeat(2, 1fr);
               gap: 20px;
          }

          .grid-demo .herobox {
               border: solid 1px purple;
               padding: 10px;
          }

          .grid-demo img {
               width: 100%;
          }
     </style>
     <div class="grid-demo">
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Grid 1</h3>
          </div>
          <div class="herobox">
               <img src="https://goprimehost.com/assets/img/hero/about.png">
               <h3>Grid 2</h3>
          </div>
     </div>

     <style>
          .row-demo {
               display: flex;
               flex-direction: row;
               align-items: center;
               gap: 20px;
               border: 2px dashed gray;
               padding: 20px;
          }

          .row-demo img {
               width: 200px;
               border-radius: 8px;
          }

          .row-demo .text {
               flex: 1;
          }
     </style>


     <!-- 5. FLEX ROW -->
     <h2>5. Flexbox Direction: Row</h2>

     <div class="row-demo">
          <div class="text">
               <h3>About Us</h3>
               <p>flex-direction: row → text left, image right</p>
          </div>
          <img src="https://goprimehost.com/assets/img/hero/about.png">
     </div>

     <!-- 6. FLEX ROW-REVERSE -->
     <h2>6. Flexbox Direction: Row-Reverse</h2>
     <style>
          .row-reverse-demo {
               display: flex;
               flex-direction: row-reverse;
               align-items: center;
               gap: 20px;
               border: 2px dashed gray;
               padding: 20px;
          }

          .row-reverse-demo img {
               width: 200px;
               border-radius: 8px;
               margin-left: 200px;
          }

          .row-reverse-demo .text {
               flex: 1;
               margin-left: 200px;
          }
     </style>

     <div class="row-reverse-demo">
          <div class="text">
               <h3>About Us</h3>
               <p>flex-direction: row-reverse → image left, text right</p>
          </div>
          <img src="https://goprimehost.com/assets/img/hero/about.png">
     </div>










     <!-- 7. FLEX COLUMN -->
     <h2>7. Flexbox Direction: Column</h2>
     <style>
          .column-demo {
               display: flex;
               flex-direction: column;
             
          }

          .column-demo img {
               width: 200px;
               border-radius: 8px;
               box-shadow: 30px 4px 10px gray;
          }

          .column-demo .text {
               flex: 1;
          }
     </style>
     <div class="column-demo">
          <div class="text">
               <h3>About Us</h3>
               <p>flex-direction: column → text on top, image below</p>
          </div>
          <img src="https://goprimehost.com/assets/img/hero/about.png">
     </div>














     <!-- 8. FLEX COLUMN-REVERSE -->
     <h2>8. Flexbox Direction: Column-Reverse</h2>
     <style>
          .column-reverse-demo {
               display: flex;
               flex-direction: column-reverse;
               align-items: center;
               gap: 20px;
               border: 2px dashed gray;
               padding: 20px;
               text-align: center;
          }

          .column-reverse-demo img {
               width: 200px;
               border-radius: 8px;
          }

          .column-reverse-demo .text {
               flex: 1;
          }
     </style>
     <div class="column-reverse-demo">
          <div class="text">
               <h3>About Us</h3>
               <p>flex-direction: column-reverse → image on top, text below</p>
          </div>
          <img src="https://goprimehost.com/assets/img/hero/about.png">
     </div>

</body>

</html>