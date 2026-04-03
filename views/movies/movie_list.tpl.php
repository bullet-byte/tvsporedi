<?php

$config['spored'] = array(
    'host' => '127.0.0.1',
    'port' => 3306,
    'username' => 'spored_prod',
    'password' => '5gLWTHg2pQR4EpE7',
    'dbname' => 'spored_prod'
);

$conn = new mysqli(
    $config['spored']['host'],
    $config['spored']['username'],
    $config['spored']['password'],
    $config['spored']['dbname'],
    $config['spored']['port']
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!$conn->set_charset("utf8mb4")) {
    printf("Error loading character set utf8mb4: %s\n", $conn->error);
    exit();
}

$sql = "SELECT * FROM movies ORDER BY slo_title ASC";
$result = $conn->query($sql);

$AllMovies = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $AllMovies[] = $row;
    }
} else {
    echo "0 results";
}
$conn->close();

?>

<div class="content">
    <div class="content__right">
        <div class="content__header">
            <h1><?php echo $this->c->l->Get ( 'MovieListTitle' ); ?></h1>
        </div>
        <div class="program">
            <div class="content__list">
                <div class="program__wide">
                    <ul class="movie__list--nav">
                        <li><a href="#">.</a></li>
                        <li><a href="##">#</a></li>
                        <li><a href="#0">0</a></li>
                        <li><a href="#1">1</a></li>
                        <li><a href="#2">2</a></li>
                        <li><a href="#3">3</a></li>
                        <li><a href="#4">4</a></li>
                        <li><a href="#5">5</a></li>
                        <li><a href="#6">6</a></li>
                        <li><a href="#7">7</a></li>
                        <li><a href="#8">8</a></li>
                        <li><a href="#9">9</a></li>
                        <li><a href="#a">a</a></li>
                        <li><a href="#A">A</a></li>
                        <li><a href="#B">B</a></li>
                        <li><a href="#C">C</a></li>
                        <li><a href="#Č">Č</a></li>
                        <li><a href="#D">D</a></li>
                        <li><a href="#E">E</a></li>
                        <li><a href="#F">F</a></li>
                        <li><a href="#G">G</a></li>
                        <li><a href="#H">H</a></li>
                        <li><a href="#I">I</a></li>
                        <li><a href="#J">J</a></li>
                        <li><a href="#K">K</a></li>
                        <li><a href="#L">L</a></li>
                        <li><a href="#M">M</a></li>
                        <li><a href="#N">N</a></li>
                        <li><a href="#O">O</a></li>
                        <li><a href="#P">P</a></li>
                        <li><a href="#Q">Q</a></li>
                        <li><a href="#R">R</a></li>
                        <li><a href="#S">S</a></li>
                        <li><a href="#Š">Š</a></li>
                        <li><a href="#T">T</a></li>
                        <li><a href="#U">U</a></li>
                        <li><a href="#V">V</a></li>
                        <li><a href="#W">W</a></li>
                        <li><a href="#x">x</a></li>
                        <li><a href="#X">X</a></li>
                        <li><a href="#Y">Y</a></li>
                        <li><a href="#Z">Z</a></li>
                        <li><a href="#Ž">Ž</a></li>
                    </ul>
                    <ul class="movie__list">
                        <?php
                        $y = count (  $AllMovies );
                        $previous = null;

                        foreach ( $AllMovies as $movie ) 
                        {
                            $firstLetter = mb_substr ( $movie['slo_title'], 0, 1, "utf-8");
                            if ( $previous !== $firstLetter )
                                echo '<li class="LetterBreaker"><h2 id="' . $firstLetter .'">' . $firstLetter .'</h2></li>';
                        
                            ?>
                            <li>
                                <a href="<?php echo ( Config::Get ( 'common', 'url', 'Base' ) . 'filmi/' . $movie['imdb_year'] . '/' . $movie['url'] . '/' . $movie['movie_id'] . '/' ); ?>"><?php echo $movie['slo_title']; ?></a><?php if ( $movie['slo_title'] != $movie['imdb_title'] ) : ?>, 
                                <?php echo strlen ( $movie['imdb_title'] ) > 50 ? substr ( $movie['imdb_title'],0,50 ) . '...' : $movie['imdb_title']; ?><?php endif ;?>, <?php echo $movie['imdb_year']; ?>
                            </li>		
                            <?php
                            $previous = $firstLetter;	
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="center__item">
            <div class="center__item--mobile"><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7409505484441359"
     crossorigin="anonymous"></script>
<!-- Spored Mobile -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-7409505484441359"
     data-ad-slot="8707355563"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script></div>
        </div>
    </div>
</div>