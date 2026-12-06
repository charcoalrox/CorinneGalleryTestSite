<!DOCTYPE html>
<html lang="en">

<head>
    <title>Corinne's super awesome portfolio site</title>
    <meta charset = "UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="app.js"></script>
</head>
<body onclick="closeBurger(event)">

    <?php
        $dirpath=".\\art";
        $filenames="";

        $descriptionsPath = $dirpath . "\\descriptions.json";
        $descriptions = json_decode(file_get_contents($dirpath."\\descriptions.json"), true);
        $artworks = [];

        if(is_dir($dirpath)){
            $files=opendir($dirpath);
            if($files){
                while(($filename=readdir($files)) !== false){
                    if($filename!="." && $filename!=".." && $filename != "descriptions.json"){
                        $filenames.="$filename,";
                        $artworks[] = [
                            "filename" => $filename,
                            "description" => $descriptions[$filename] ?? ""
                        ];
                    }
                }

                closedir($files);
            }
        }
    ?>

    <!--Banner-->
    <div class = "banner-container">
        <img src = ./media/Logo.png alt="Circular photo of a troll doll wearing an artists outfit and holding a paintbrush">
        <p>Corinne's awesome art portfolio page</p>
    </div>

    <!--burger overlay div-->
    <div>
            <!--Button to summon hyperlink overlay-->
        <div class="burger-button" id="burger-family" onclick="openBurgerMenu(this)">
            <div class="bar1"></div>
            <div class="bar2"></div>
            <div class="bar3"></div>
        </div>

        <!--Links to other web pages-->
        <div class="burger-overlay" id="burger-contents">
            <a href="index.php" class="burger-link">gallery</a>
            <br>
            <a href="about.html" class="burger-link">about</a>
            <br>
            <br>
            <div>
                <p><u>Like what you see? Contact me!</u></p>
                <!-- <p>corinnekbarber@gmail.com</p> -->
                <div class="container">
                    <a href="https://www.instagram.com/speckledglowworm/">
                        <img src="media/InstagramIcon.png" class="socialsicon">
                    </a>
                    <a href="mailto:corinnekbarber@gmail.com/">
                        <img src="media/EmailIcon.png" class="socialsicon">
                    </a>
                </div>
            </div>
        </div>
    </div>



    <!--Gallery section-->
    <div id="imagegrid" class="gridContainer" >

        
    </div>

    <!--TODO: Move this into app.js-->
    <script>
        var art_folder_cont = "<?php echo $filenames; ?>";

        var art_folder_sep = art_folder_cont.split(",");
        let container = document.querySelector('#imagegrid');

        for (var i = 0; i < art_folder_sep.length; i++){
            if (!(art_folder_sep[i].endsWith(".json")) && art_folder_sep[i]){
                let div = document.createElement('div');
                let img = document.createElement('img');

                // container.appendChild(div);
                container.appendChild(ImageGridItem(img, i));
            }
        }

        
        function ImageGridItem(image, i) {
            const img = document.createElement('img');

            img.className = 'img';
            img.src = "art/" + art_folder_sep[i];
            img.alt = art_folder_sep[i];
            img.id="image-clicked"
            img.addEventListener("click", () => displayArt(img));

            img.style.gridColumnEnd = `span ${getSpanEstimate(image.width)}`;
            img.style.gridRowEnd = `span ${getSpanEstimate(image.height)}`;

            return img;
        }


        function getSpanEstimate(size) {
            if (size > 250) {
                return 2;
            }

            return 1;
        }


    // Open larger view of gallery art piece and all information on art clicked
    async function displayArt(self) {

        var displayed = document.getElementById("displayBlock");

        title = self.src;
        description = self.src

        title = title.split("/").pop().split('?')[0]; // separate file path from source
        filename = title.replaceAll("%20", " "); // turn spaces into proper white space
        title = filename.split(".").slice(0, -1).join(); // Remove file extension from filepath

        // Aquire description from labeled text file
        fetch("art/descriptions.json")
            .then(response => response.json())
            .then(descriptions => {

                if (descriptions[filename]){
                    displayed.getElementsByClassName("displayDescription")[0].style.display = "block"
                    displayed.getElementsByClassName("displayDescriptionText")[0].textContent = descriptions[filename];
                }
                else{
                    displayed.getElementsByClassName("displayDescription")[0].style.display = "none";
                }
            });

        displayed.getElementsByClassName("displayImg")[0].src=self.src; // popup to display gallery item in full resolution
        displayed.getElementsByClassName("displayTitleText")[0].textContent = title;

        displayed.style.display="flex";
    }

    </script>

    <!-- <div class="fullImgWrapper">
        <img src = "art/Lock and Flowers.png">
    </div> -->

    <div class="displayBackground" id="displayBlock" onclick="hideElement(this)">

        <!--X button for leaving larger image view-->
        <div class="displayExitButton">
            <div class="xBar1"></div>
            <div class="xBar2"></div>
        </div>

        <div class="displayDescriptionDivLocation"> <!--Full display div-->
            <div class="displayTitleDivLocation">
                <img src="art/Lock and Flowers.png" class="displayImg"> <!--Image-->
                <div class="displayTitle">                              <!--Image Title-->
                    <p class="displayTitleText">
                    Lock and Flowers
                    </p>
                </div>
            </div>
            <div class="displayDescription"> <!--Image Description-->
                <p style="padding: 10px;"><u>About Piece</u></p>
                <p class="displayDescriptionText">Image Description can be really long because I think auto-wrapping is a thing</p>
            </div>
        </div>
    </div>

</body>