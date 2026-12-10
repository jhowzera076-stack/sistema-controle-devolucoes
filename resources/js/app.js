window.toggleMenu = function (id) {

    document.querySelectorAll('.menu-acoes').forEach(menu => {

        if (menu.id !== `menu-${id}`) {

            menu.classList.remove('show');

        }

    });

    const menu = document.getElementById(`menu-${id}`);

    if (menu) {

        menu.classList.toggle('show');

    }

};

document.addEventListener('click', function (e) {

    if (!e.target.closest('.dropdown-acoes')) {

        document.querySelectorAll('.menu-acoes').forEach(menu => {

            menu.classList.remove('show');

        });

    }

});
