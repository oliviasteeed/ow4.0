<?php
require('util/header.php');

$proj_info = getProjectData();

?>

<!-- main content section -->

<div class="content">

    <div class="content-landing">

        <div class="content-title">
            <h1><span class='hidden-o'>O</span>liviaWorld
                <img class='invert'src="media/gif/titlegif_black.gif" alt="title gif" />
            </h1>
        </div>

        <div class="content-scrolldown">
            <p class="mini-text">join the revolution</p>
            <img class='invert' src="media/gif/scrolldown_black.gif" alt="scroll down indicator" />
        </div>
    </div>


    <div class="about-section">

        <div class="h2-with-gif">
            <h2>Hi I'm Olivia and I like making things make sense. </h2>
            <img src="media/gif/oliviahover.gif" alt="olivia says hi">
        </div>

        <div class="content-about">
            <p class="p-large">I’m passionate about learning, because almost nothing in the brain is fixed. We hold the
                potential for
                limitless self expansion, and it should be a delightful experience crafted with care and intention.</p>
            <br>

            <p class="p-large">Design is not just about making things intuitive or frictionless, it’s about the kind of
                person those afforded actions make us. The systems we use, the technologies we interact with, shape who
                we are, and
                that is not a responsibility to take lightly.</p><br>

            <p class="p-large">We’ve already done a lot of damage, now let’s do some good.</p><br>
        </div>
    </div>


    <?php
    // get all project preview data to put in the cards
    
    $casestudy_array = [];
    $persproj_array = [];
    $writing_array = [];

    foreach ($proj_info as $proj) {
        $project = [
            'title' => $proj['title'],
            'description' => $proj['description'],
            'link' => $proj['link'],
            'img' => $proj['preview_img']
        ];

        if ($proj['project_type'] == 'casestudy') {
            $casestudy_array[] = $project;
        } else if ($proj['project_type'] == 'personal') {
            $persproj_array[] = $project;
        } else {
            $writing_array[] = $project;
        }
    }

    // case studies section //
    echo '<section class="content-section">';

    echo '<h3>CASE STUDIES</h3>';
    echo '<div class="case-studies">';

    foreach ($casestudy_array as $project) {
        $image_folder = $project['img'];

        $images = [];
        if ($image_folder) {
            $image_path = "media/img/{$image_folder}";
            $glob = glob($image_path . '/*.{png,jpg,jpeg,gif,webp}', GLOB_BRACE);
            if ($glob) {
                sort($glob, SORT_NATURAL);
                $images = $glob;
            }
        }

        $default_image = !empty($images)
            ? $images[count($images) - 1]
            : 'media/img/' . $project['img'];
        $data_images = !empty($images)
            ? htmlspecialchars(json_encode($images), ENT_QUOTES, 'UTF-8')
            : '';

        echo '<section onclick="window.location.href=\'project.php?project=' . $project['title'] . '\'" class="card case-study-card"' . (!empty($data_images) ? ' data-images="' . $data_images . '"' : '') . '>';
        echo '<img src="' . $default_image . '" alt="project preview image">';
        echo '<h4><a href="' . $project['link'] . '">' . $project['title'] . '</a></h4>';
        echo '<p>' . $project['description'] . '</p>';
        echo '</section>';
    }
    echo '</div>';
    echo '</section>';

    // personal projects section //
    echo '<section class="content-section">';
    echo '<h3>SIDE PROJECTS</h3>';
    echo '<div class="side-projects">';

    foreach ($persproj_array as $project) {
        $image_folder = $project['img'];

        $images = [];
        if ($image_folder) {
            $image_path = "media/img/{$image_folder}";
            $glob = glob($image_path . '/*.{png,jpg,jpeg,gif,webp}', GLOB_BRACE);
            if ($glob) {
                sort($glob, SORT_NATURAL);
                $images = $glob;
            }
        }
        $default_image = !empty($images)
            ? $images[count($images) - 1]
            : 'media/img/' . $project['img'];
        $data_images = !empty($images)
            ? htmlspecialchars(json_encode($images), ENT_QUOTES, 'UTF-8')
            : '';

        echo '<section class="card case-study-card"' . (!empty($data_images) ? ' data-images="' . $data_images . '"' : '') . '>';
        echo '<img src="' . $default_image . '" alt="project preview image">';
        echo '<h4><a target="_blank" href="' . $project['link'] . '">' . $project['title'] . '</a></h4>';
        echo '<p>' . $project['description'] . '</p>';
        echo '</section>';
    }
    echo '</div>';
    echo '</section>';

    
    // writing projects section //
    echo '<section class="content-section">';
    echo '<h3>WRITING PROJECTS</h3>';
    echo '<div class="writing-projects">';

    foreach ($writing_array as $project) {
        echo '<section class="card">';
        echo '<h4><a target="_blank" href="' . $project['link'] . '">' . $project['title'] . '</a></h4>';
        echo '<p>' . $project['description'] . '</p>';
        echo '</section>';
    }
    echo '</div>';
    echo '</section>';


    // echo '<h3>PERSONAL PROJECTS</h3>';
    
    // echo '<section>';
    // echo '<h4><a href="' . $link . '">' . $title . '</a></h4>';
    // echo '<p>' . $desc . '</p>';
    // echo '<img src="media/img/' . $img . '" alt="project preview image" />';
    // echo '</section>';
    




    ?>




</div>

<?php
require('util/footer.php');
?>