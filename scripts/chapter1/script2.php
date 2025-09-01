<p>JavaScript (JS) — это легковесный интерпретируемый (или JIT-компилируемый) язык программирования с функциями первого
    класса.</p>

<?php
    echo 'А эту строку файла — разберёт.';
?>

<p>PHP-интерпретатор игнорирует всё, что разместили вне пары открывающего и закрывающего тегов, что разрешает добавлять
    в файлы смешанное содержимое. </p>

<?php
    echo "Привет\n";
    echo "Привет\n";
    $expression = false;
    $highlight = false;
?>

<h3>Продвинутый выход из режима HTML-разметки с условиями</h3>

<?php if($expression == true): ?>
    Если истинно: то отобразится
<?php else: ?>
    Если не истинно: то это отобразится
<?php endif; ?>

<h4>PHP "не видит" ничего, что находится вне <code> < ?php ... ?> </code></h4>

<style>
    .highlight{
        color: blue;
    }
</style>


<p<?php if ($highlight): ?> class="highlight"<?php endif; ?> >This is a paragraph.</p>

<?php
    $file_contents  = "<?php die(); ?>" . "\n";
?>

<?php for($i=0; $i < 5; $i++): ?>
    Hello, there! <br>
<?php endfor; ?>

<?php
    echo '<a href="/">Вернуться назад</a>';
?>