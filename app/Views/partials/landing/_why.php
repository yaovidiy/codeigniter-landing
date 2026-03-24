<style>
    .why {
        width: 100%;
        padding-block: 100px;
        background-color: #402640;
    }

    .why__container {
        display: flex;
        align-items: center;
        gap: 65px;
    }

    .why__image {
        position: relative;
        width: 268px;
        height: 176px;
        flex-shrink: 0;
    }

    .why__image-background {
        width: 100%;
        height: 100%;
        background: linear-gradient(122deg, #E01A59 -6.28%, #460A48 85.62%);
        opacity: 0.8;
        filter: blur(44.5px);
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
    }

    .why__image img {
        width: 100%;
        height: auto;
        position: absolute;
        background: transparent;
        top: 0;
        left: 0;
        z-index: 2;
    }

    .why__text {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .why__text p {
        font-size: 16px;
        line-height: 28px;
        font-weight: 300;
        color: var(--text-white);
    }

    /* Tablet */
    @media (max-width: 991px) {
        .why {
            padding-block: 60px;
        }

        .why__container {
            flex-direction: column;
            gap: 30px;
        }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .why {
            padding-block: 40px;
        }

        .why__container {
            gap: 24px;
        }

        .why__image {
            display: none;
        }
    }
</style>

<section class="why">
    <div class="container">
        <div class="why__container">
            <div class="why__image">
                <div class="why__image-background"></div>
                <img src="<?= base_url('images/html_to_pdf.png') ?>" alt="HTML to PDF">
            </div>
            <div class="why__text">
                <h2 class="secondary-heading">
                    Why make a <span class="text-highlight">C++ PDF Library</span>
                </h2>

                <p>
                    C++ is one of the most popular, oldest, and important programming languages in use, being the language of choice in low-level systems and network programming and other domains where performance is critical.
                </p>

                <p>
                    The release of IronPDF for C++ will aid developers in building performant applications that can carry out PDF-related processing tasks
                </p>
            </div>
        </div>

    </div>
</section>