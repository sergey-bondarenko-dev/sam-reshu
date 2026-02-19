<?php get_header(); ?>

    <main class="content page d-flex flex-column">
        <div class="page__header">
            <h1 class="page__title container text-center">
                404! Страница не найдена...
            </h1>
        </div>
        <div class="page__inner container d-flex flex-column flex-grow-1">
            <div class="page__body d-flex align-items-center justify-content-center flex-grow-1">
                <div class="d-flex flex-wrap gap-3 align-items-center justify-content-center w-100">
                    <a href="javascript:history.back()" class="d-inline-block text-center button button--lg"
                       style="width: 300px">Назад
                    </a>
                    <a class="d-inline-block text-center button button--lg" href="<?php echo home_url( '/' ); ?>"
                       style="width: 300px">На главную</a>
                </div>
            </div>
        </div>
    </main>

<?php get_footer();
