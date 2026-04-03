document.addEventListener('DOMContentLoaded', function() {
    const toggleElements = document.querySelectorAll('.program__box--title a, .program__box--title .more__info');
    const searchBtn = document.querySelector('.search__btn');
    const navBtn = document.querySelector('.nav__btn');
    const expandableLink = document.getElementById('expandable-link');
    const expandableContent = document.querySelector('.expandable');
    const selectElement = document.getElementById('locationChanger');

    if (selectElement) {
        selectElement.addEventListener('change', function() {
            const value = this.value;
            if (value) {
                window.location.href = value;
            }
        });
    }

    if (searchBtn) {
        searchBtn.addEventListener('click', function(event) {
            event.preventDefault();
            searchBtn.classList.toggle('active');

            const imgElement = searchBtn.querySelector('img');
            if (imgElement) {
                if (imgElement.src.includes('/media/search.svg')) {
                    imgElement.src = imgElement.src.replace('/media/search.svg', '/media/close.svg');
                } else {
                    imgElement.src = imgElement.src.replace('/media/close.svg', '/media/search.svg');
                }
            }

            const searchElement = document.querySelector('.search');
            if (searchElement) {
                searchElement.classList.toggle('active');
            }
        });
    }

    if (navBtn) {
        navBtn.addEventListener('click', function(event) {
            event.preventDefault();

            navBtn.classList.toggle('active');

            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('active');
            }
        });
    }

    if (toggleElements.length > 0) {
        toggleElements.forEach(element => {
            element.addEventListener('click', function(event) {
                event.preventDefault();

                const programBox = element.closest('.program__box');
                const programText = element.closest('.program__box--title').nextElementSibling;
                const moreInfo = element.closest('.program__box--title').querySelector('.more__info');

                if (programText) {
                    programText.classList.toggle('open');
                    if (moreInfo) {
                        moreInfo.classList.toggle('active');
                    }
                }
            });
        });
    }

    if (expandableLink && expandableContent) {
        expandableLink.addEventListener('click', function(e) {
            e.preventDefault();

            if (expandableContent.classList.contains('expanded')) {
                expandableLink.textContent = 'že predvajano';
            } else {
                expandableLink.textContent = 'zapri';
            }

            expandableContent.classList.toggle('expanded');
        });
    }
    
    document.querySelectorAll('a[href^="#"]:not(.go-top)').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
        e.preventDefault();

        const targetId = this.getAttribute('href').substring(1);
        if (targetId === '') {
            console.error('The target ID is empty.');
            return;
        }

        let targetElement;

        try {
            targetElement = document.querySelector(`#${CSS.escape(targetId)}`);
        } catch (error) {
            console.error('Invalid selector:', error);
            return;
        }

        if (targetElement) {
            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - 110;
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
        });
    });

    var goTopButton = document.querySelector('.go-top');

    function adjustButtonPosition() {
        var scrollFromTop = window.scrollY;
        var windowHeight = window.innerHeight;
        var bodyHeight = document.body.offsetHeight;

        var bottomPosition = bodyHeight - scrollFromTop - windowHeight;

        if (bottomPosition <= 60) {
            goTopButton.style.bottom = (60 - bottomPosition + 20) + 'px';
        } else {
            goTopButton.style.bottom = '20px';
        }
    }

    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            goTopButton.style.display = 'block';
            setTimeout(() => goTopButton.classList.add('show'), 10);
        } else {
            goTopButton.classList.remove('show');
            setTimeout(() => {
                if (window.scrollY <= 100) {
                    goTopButton.style.display = 'none';
                }
            }, 500);
        }

        adjustButtonPosition();
    });

    document.querySelector('.go-top').addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({top: 0, behavior: 'smooth'});
    });
});