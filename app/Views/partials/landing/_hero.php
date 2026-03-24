<style>
    .hero__pdf-image {
        position: absolute;
        top: -88px;
        right: 0;
    }

    .hero__container {
        display: inline-flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 40px;
        padding-block: 34px;
    }

    .hero__logo {
        width: 232px;
        height: 40px;
    }

    .hero__subcontainer {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .hero__gradient {
        width: 100%;
        padding-block: 50px;
        background: linear-gradient(90deg, #8E608E 28.16%, #402640 67.82%, #371A34 83.75%);
    }

    .hero__input-group {
        display: flex;
        width: 530px;
        height: 64px;
        padding-left: 26px;
        justify-content: space-between;
        align-items: center;
        border-radius: 81px;
        border: 3px solid var(--c-6-aac-6, #C6AAC6);
        background: #FFF;
    }

    .hero__input-group input {
        width: 100%;
        height: 100%;
        border: none;
        outline: none;
        background-color: #FFF;
        font-size: 14px;
        font-weight: 500;
        color: var(--color-secondary-darker);
    }

    .hero__input-group input::placeholder {
        color: var(--color-secondary-darker);
    }

    .hero__input-group input:focus {
        outline: none;
        box-shadow: none;
    }

    .hero__input-group .input-group-text {
        width: 180px;
        height: 100%;
        font-size: 16px;
        font-weight: 700;
        background-color: var(--color-accent-red);
        border-radius: 79px !important;
        color: var(--text-white);
        padding-inline: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero__text-block {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .hero__input-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .hero__coming-soon {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: 32px;
    }

    .hero__coming-soon-badge {
        padding-block: 2px;
        padding-inline: 18px;
        display: flex;
        gap: 10px;
        align-items: center;
        border-radius: 126px;
        background-color: var(--color-primary-light);
        color: var(--text-purple);
        font-weight: 700;
        font-size: 14px;
        line-height: 28px;
    }

    .hero__coming-soon-text {
        color: var(--text-white);
        margin: 0;
    }

    /* Tablet */
    @media (max-width: 991px) {
        .hero__pdf-image {
            display: none;
        }

        .hero__input-group {
            width: 100%;
            max-width: 530px;
        }

        .hero__coming-soon {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .hero__container {
            gap: 24px;
            padding-block: 20px;
        }

        .hero__gradient {
            padding-block: 30px;
        }

        .hero__input-group {
            width: 100%;
            height: auto;
            min-height: 50px;
            padding-left: 16px;
        }

        .hero__input-group .input-group-text {
            width: auto;
            font-size: 14px;
            padding-inline: 16px;
            white-space: nowrap;
        }

        .hero__coming-soon {
            margin-top: 20px;
        }

        .hero__coming-soon-text {
            font-size: 13px;
        }
    }
</style>

<section class="position-relative">
    <img src="<?= base_url('images/pdf_image.png') ?>" alt="" class="hero__pdf-image">
    <section class="hero">
        <div class="container">
            <div class="hero__container">
                <img src="<?= base_url('images/LOGO.svg') ?>" alt="Iron PDF Logo" class="hero__logo">

                <div class="hero__subcontainer">
                    <p class="subheading">
                        Building on the success of IronPDF for .NET
                    </p>
                    <h1 class="main-heading">
                        Beta Software Program<br /> <span class="text-highlight">IronPDF for C++</span>
                    </h1>
                    <p class="hero-caption text-purple">Coming soon</p>
                </div>
            </div>
        </div>
    </section>
    <section class="hero__gradient">
        <div class="container">
            <div class="hero__input-container">
                <div class="hero__text-block">
                    <h2 class="secondary-heading">
                        Be one of the first
                    </h2>
                    <p class="subheading">
                        Sign up NOW to get early access!
                    </p>
                </div>

                <div class="input-group hero__input-group w-full">
                    <input type="text" class="form-control" placeholder="Enter email adress" aria-label="Recipient's username" aria-describedby="basic-addon2">
                    <button class="input-group-text" id="basic-addon2">Sign up now
                        <i class="fa-solid fa-caret-right"></i>
                    </button>
                </div>
            </div>

            <div class="hero__coming-soon">
                <span class="hero__coming-soon-badge">
                    # Coming Soon
                </span>

                <p class="hero__coming-soon-text">
                    IronPDF Beta Program also coming soon for <b>Python</b> | <b>Node.JS</b> | <b>Java</b>
                </p>
            </div>
        </div>
    </section>
</section>