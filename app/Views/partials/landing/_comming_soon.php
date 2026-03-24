    <style>
        .comming-soon {
            width: 100%;
            padding-block: 48px;
            position: relative;
        }

        .comming-soon__background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(144deg, #E01A59 -32.66%, #460A48 71.03%);
            opacity: 0.3;
            filter: blur(117.5px);
        }

        .comming-soon__title {
            position: relative;
            display: flex;
            justify-content: center;
            width: fit-content;
            margin-inline: auto;
        }

        .comming-soon__title-badge {
            position: absolute;
            top: -55px;
            right: -85px;
        }

        .comming-soon__tags {
            margin-top: 50px;
            display: flex;
            gap: 26px;
            align-items: center;
        }

        .comming-soon__title-wrapper {
            padding-block: 48px;
        }

        .comming-soon__tag-hash {
            font-weight: 700;
        }

        .comming-soon__tag-separator {
            width: 1px;
            height: 26px;
            background-color: #402640;
        }

        .comming-soon__description {
            padding-block: 55px;
            position: relative;
        }

        .comming-soon__description-inner {
            z-index: 1;
            background: transparent;
            position: relative;
        }

        .comming-soon__description-text {
            margin-bottom: 22px;
        }

        .comming-soon__description-bold {
            font-weight: 500;
        }

        .comming-soon__overlay {
            background: rgba(23, 6, 23, 0.30);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        /* Tablet */
        @media (max-width: 991px) {
            .comming-soon__tags {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .comming-soon__tag-separator {
                display: none;
            }

            .comming-soon__title-badge {
                top: -40px;
                right: -60px;
                width: 50px;
                height: auto;
            }
        }

        /* Mobile */
        @media (max-width: 576px) {
            .comming-soon__title-wrapper {
                padding-block: 24px;
            }

            .comming-soon__tags {
                margin-top: 24px;
                gap: 12px;
            }

            .comming-soon__description {
                padding-block: 30px;
            }

            .comming-soon__title-badge {
                top: -30px;
                right: -45px;
                width: 40px;
            }
        }
    </style>
    <section class="comming-soon">
        <div class="container">

            <div class="comming-soon__title-wrapper">
                <div class="comming-soon__title secondary-heading">
                    IronPDF for C++
                    <img class="comming-soon__title-badge" src="<?= base_url('images/badge.svg') ?>" alt="">
                </div>
            </div>

            <div class="comming-soon__tags">
                <p class="tag">
                    <b class="comming-soon__tag-hash">#</b>

                    Generate PDFs from HTML in C++
                </p>

                <div class="comming-soon__tag-separator"></div>

                <p class="tag">
                    <b class="comming-soon__tag-hash">#</b>

                    Combine, split, and modify PDFs quickly in C++
                </p>

                <div class="comming-soon__tag-separator"></div>

                <p class="tag">
                    <b class="comming-soon__tag-hash">#</b>

                    Extract text and images from PDFs using C++
                </p>
            </div>
        </div>
    </section>

    <div class="comming-soon__description">
        <div class="container comming-soon__description-inner">
            <p class="tag comming-soon__description-text">
                The new <b class="comming-soon__description-bold">IronPDF library for C++</b> will enhance the C++ developer’s tool set with robust PDF generation and conversion capabilities. Developers will be able to generate new PDFs from HTML content (from text or from URL), as well as to combine, split, extract, and modify content from existing PDFs.
            </p>

            <p class="tag">
                <b class="comming-soon__description-bold">IronPDF for C++</b> will help developers create C++ applications that can do all of these PDF processing tasks and more, with speed, precision, control, and excellence.
            </p>
        </div>
        <div class="comming-soon__background"></div>
        <div class="comming-soon__overlay"></div>
    </div>