<?php get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

<?php
    $audio_url = get_field('episode_audio');  
    $episode_number = get_field('episode_number');
    $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: 'https://via.placeholder.com/350x250';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* GRADIENT HERO */
.hero-gradient {
    background: linear-gradient(110deg, #7c4dff, #6a5af9, #5a49f8, #9b41f7, #ff4ecd);
    border-radius: 20px;
    color: #fff;
}

/* AUDIO PLAYER */
.audio-player { display: flex; align-items: center; gap: 15px; }
.audio-progress-bg { width: 100%; height: 6px; background: rgba(255,255,255,0.3); border-radius: 50px; cursor:pointer; }
.audio-progress-fill { width: 0; height:100%; background:#fff; border-radius:50px; }

/* SIDEBAR */
.sidebar-box { background:#fff; border-radius:20px; padding:20px; }
.sidebar-avatar { width:45px; height:45px; border-radius:50%; object-fit:cover; }

/* EPISODE CARDS */
.episode-card { border-radius:20px; padding:25px; color:#fff; height:170px; display:flex; justify-content:space-between; flex-direction:column; }
.card-gradient-blue { background: linear-gradient(120deg,#007bff,#4e6cff); }
.card-gradient-purple { background: linear-gradient(120deg,#7c4dff,#d05cff); }
.card-gradient-pink { background: linear-gradient(120deg,#ff4ecd,#ff7edb); }
</style>

<!-- HERO -->
<div class="container py-5">
    <div class="hero-gradient p-5 d-flex flex-column flex-lg-row align-items-center">

        <div class="flex-grow-1">
            <h2 class="fw-bold mb-2"><?php the_title(); ?></h2>
            <p class="small opacity-75">
                <?php echo get_the_date('M j, Y'); ?>
                <?php if ($episode_number) echo " · Episode " . $episode_number; ?>
            </p>

            <!-- AUDIO PLAYER -->
            <div class="audio-player mt-4">

                <button class="btn btn-light rounded-circle play-btn">▶</button>

                <audio id="podcast-audio" preload="metadata">
                    <source src="<?php echo esc_url($audio_url); ?>" type="audio/mp3">
                </audio>

                <div class="audio-progress flex-grow-1 mx-3">
                    <div class="audio-progress-bg">
                        <div class="audio-progress-fill"></div>
                    </div>
                </div>

                <div class="audio-time small opacity-75">
                    <span id="current-time">0:00</span> /
                    <span id="duration">0:00</span>
                </div>

            </div>
        </div>

        <div class="mt-4 mt-lg-0 ms-lg-5">
            <img src="<?php echo esc_url($thumbnail); ?>" class="img-fluid rounded-3">
        </div>

    </div>
</div>

<!-- CONTENT -->
<div class="container pb-5">
    <div class="row">

        <!-- LEFT CONTENT -->
        <div class="col-lg-8">

            <h4 class="fw-bold">Notes</h4>
            <p class="text-muted"><?php the_content(); ?></p>

            <!-- TOPICS (ACF Repeater) -->
            <?php if ( have_rows('topics') ) : ?>
                <h4 class="fw-bold mt-4">Topics</h4>
                <ul class="list-unstyled text-muted">
                    <?php while ( have_rows('topics') ) : the_row(); ?>
                        <li>› <?php echo esc_html( get_sub_field('topic_text') ); ?></li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>

        </div>

        <!-- SIDEBAR -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="sidebar-box shadow-sm">

                <h6 class="fw-bold mb-3">Hosts & Guests</h6>

                <!-- HOSTS LOOP -->
                <?php if ( have_rows('hosts') ) : ?>
                    <?php while ( have_rows('hosts') ) : the_row(); 
                        $photo = get_sub_field('host_photo') ?: 'https://via.placeholder.com/80';
                        $name = get_sub_field('host_name');
                        $user = get_sub_field('host_username');
                    ?>
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?php echo esc_url($photo); ?>" class="sidebar-avatar me-3">
                            <div>
                                <strong><?php echo esc_html($name); ?></strong><br>
                                <small class="text-muted">@<?php echo esc_html($user); ?></small>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<!-- NEXT EPISODES LOOP -->
<div class="container py-5">
    <div class="bg-white p-4 rounded-4 shadow-sm">
        <div class="row g-4">

            <?php
            $next_episodes = new WP_Query([
                'post_type' => 'podcast',
                'posts_per_page' => 3,
                'post__not_in' => [get_the_ID()],
            ]);

            $gradients = ['card-gradient-blue','card-gradient-purple','card-gradient-pink'];
            $i = 0;

            while ($next_episodes->have_posts()) : $next_episodes->the_post();
                $g = $gradients[$i % 3];
                $i++;
            ?>

            <div class="col-md-4">
                <div class="episode-card <?php echo $g; ?>">
                    <div>
                        <h6 class="fw-bold"><?php the_title(); ?></h6>
                        <p class="small opacity-75 mb-0">
                            <?php echo get_the_date('M j, Y'); ?>
                        </p>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="btn btn-light rounded-circle" style="width: 45px!important;">▶</a>
                </div>
            </div>

            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</div>

<?php endwhile; endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AUDIO SCRIPT -->
<script>
const audio = document.getElementById("podcast-audio");
const playBtn = document.querySelector(".play-btn");
const progressBg = document.querySelector(".audio-progress-bg");
const progressFill = document.querySelector(".audio-progress-fill");
const currentTimeEl = document.getElementById("current-time");
const durationEl = document.getElementById("duration");
let isPlaying = false;

playBtn.addEventListener("click", () => {
    if (isPlaying) { audio.pause(); playBtn.textContent = "▶"; }
    else { audio.play(); playBtn.textContent = "❚❚"; }
    isPlaying = !isPlaying;
});

audio.addEventListener("loadedmetadata", () => {
    durationEl.textContent = formatTime(audio.duration);
});

audio.addEventListener("timeupdate", () => {
    progressFill.style.width = (audio.currentTime / audio.duration) * 100 + "%";
    currentTimeEl.textContent = formatTime(audio.currentTime);
});

progressBg.addEventListener("click", e => {
    const rect = progressBg.getBoundingClientRect();
    const percent = (e.clientX - rect.left) / rect.width;
    audio.currentTime = percent * audio.duration;
});

function formatTime(sec) {
    const m = Math.floor(sec / 60);
    const s = String(Math.floor(sec % 60)).padStart(2, '0');
    return `${m}:${s}`;
}
</script>

<?php get_footer(); ?>
