<nav class="daily__nav">
    <ul>
        <?php $i = 0; foreach ( $Days as $key => $day ): ?> 
        <li <?php if ( $day['selected'] == true ): ?>id="DaySelected"<?php endif ?>>
            <a href="<?php echo $day['url_link'] ?>">
                <strong><?php echo $day['day'] ?></strong>
                <?php echo $day['display'] ?>
            </a>
        </li>
        <?php $i++; endforeach ?>
    </ul>
    
    <select id="locationChanger">
        <?php $i = 0; foreach ( $Days as $key => $day ): ?> 
        <option value="<?php echo $day['url_link'] ?>" <?php if ( $day['selected'] == true ): ?>selected="selected"<?php endif ?>><?php echo $day['day'] ?> - <?php echo $day['display'] ?></option>
        <?php $i++; endforeach ?>
    </select>
</nav>