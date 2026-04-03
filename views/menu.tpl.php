<aside class="sidebar">
    <?php if ( $DisplayType == 'normal' ): ?>
		<?php foreach ( $StationsCategories as $key => $category ): ?>
            <div class="menu__box">
                <h2><?php echo $category['title'] ?></h2>
                <ul>
                    <?php $i = 0; foreach ( $category['stations'] as $key2 => $station ): ?>
                    <li<?php if ( $i === 0 ): ?> class="MenuItemFirst"<?php endif ?><?php if ( $station['url_title'] == $this->c->request->Url ( 0 ) ): ?> id="MenuItemSelected"<?php endif ?>>
                        <a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" class="icon icon-<?php echo $station['url_title'] ?>" title="<?php echo $station['fullname'] ?>">
					
                        <?php /*
                        <?php if ( $station['has_logo'] == '1' ) : ?>
                            <img loading="lazy" src="<?php echo $this->c->urlConfig['SysImages'] ?>stations/<?php echo $station['url_title'] ?>_small.png" alt="<?php echo $station['url_title'] ?>" title="<?php echo $this->c->ml->Get ( 'TvSchedule', StrToUpper ( $station['fullname'] ) ) ?>" class="StationLogoSmall">
                        <?php else : ?>
                            <span id="Small_<?php echo $station['url_title'] ?>"></span>
                        <?php endif; ?>
                        */ ?>
                        
                        <?php echo $station['title'] ?>
                        <?php if ( $station['url_title'] == $this->c->request->Url ( 0 ) ): ?><span id="MenuItemSelectedImg"></span><?php endif ?>
                        </a>
                    </li>
                    <?php $i++; endforeach ?>
                </ul>
            </div>
        <?php endforeach ?>
	<?php else: ?>
    <div class="menu__box">
		<h2><?php echo $this->c->l->Get ( 'UsersMenu' ) ?></h2>
		<ul>
			<?php $i = 0; foreach ( $Stations as $key2 => $station ): ?>
			<li<?php if ( $i === 0 ): ?> class="MenuItemFirst"<?php endif ?><?php if ( $station['url_title'] == $this->c->request->Url ( 0 ) ): ?> id="MenuItemSelected"<?php endif ?>>
				<a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" class="MenuLink" title="<?php echo $station['title'] ?>">
				<span id="Small_<?php echo $station['url_title'] ?>"></span>
				<?php echo $station['title'] ?>
				<?php if ( $station['url_title'] == $this->c->request->Url ( 0 ) ): ?><span id="MenuItemSelectedImg"></span><?php endif ?>
				</a>
			</li>
			<?php $i++; endforeach ?>
		</ul>
	</div>
	<?php endif ?>

    <div class="sidebar__footer">
        <a href="/<?php echo $this->c->ml->Get ( 'AllStationsLink' ) ?>" alt="<?php echo $this->c->ml->Get ( 'AllStationsLinkText' ) ?>" class="all"><?php echo $this->c->ml->Get ( 'AllStationsLinkText' ) ?><span class="spinner"></span></a>
        <a href="/<?php echo $this->c->ml->Get ( 'AllMoviesLink' ) ?>" alt="<?php echo $this->c->ml->Get ( 'AllMoviesLinkText' ) ?>" class="all-movies"><?php echo $this->c->ml->Get ( 'AllMoviesLinkText' ) ?></a>
    </div>
</aside>