<style>
    .sign-up {
        width: 100%;
        padding-block: 55px;
        background-color: #260D24;
    }

    .sign-up__container {
        display: flex;
        flex-direction: column;
        gap: 30px;
        align-items: center;
    }

    .sign-up__container h2 {
        color: var(--text-white);
        text-align: center;
        font-feature-settings: 'liga' off, 'clig' off;
        font-size: 30px;
        font-weight: 900;
        line-height: 34px;
    }

    .sign-up__input-group {
        width: 600px;
        display: flex;
        min-height: 56px;
        padding: 0px 0px 0px 26px;
        flex-shrink: 0;
        background-color: var(--color-white);
        border-radius: 81px;
        border: 3px solid #E7EEF0;
        background: #FFF;
    }

    .sign-up__input-group input:focus {
        box-shadow: none;
        outline: none;
    }

    .sign-up__input-group button {
        display: inline-flex;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        align-self: stretch;
        border-radius: 27px !important;
        background: var(--color-accent-red, #E01A59);
        color: var(--text-white);
        text-align: center;
        font-size: 16px;
        font-weight: 700;
    }

    /* Tablet */
    @media (max-width: 991px) {
        .sign-up__input-group {
            width: 100%;
            max-width: 600px;
        }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .sign-up {
            padding-block: 35px;
        }

        .sign-up__container h2 {
            font-size: 24px;
            line-height: 28px;
        }

        .sign-up__input-group {
            padding: 0 0 0 16px;
        }

        .sign-up__input-group button {
            font-size: 14px;
            padding: 0 16px;
        }
    }
</style>

<section class="sign-up">
    <div class="container">
        <div class="sign-up__container">
            <h2>
                Sign up to our <span class="text-highlight">Beta Program</span>
            </h2>
            <div class="sign-up__input-group">
                <input type="email" class="form-control" placeholder="Enter email address" aria-label="Email address" aria-describedby="button-addon2">
                <button type="button" id="button-addon2">Sign up now
                    <i class="fa-solid fa-caret-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>