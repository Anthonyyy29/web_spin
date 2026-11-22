let groupedSuggestions = {};

/**
 * API mengirim "path?query=judul" tanpa encoding; encode nilai query di sisi klien.
 */
function encodeSuggestionUrl(url) {
    const marker = '?query=';
    const index = url.indexOf(marker);

    if (index === -1) {
        return url;
    }

    return url.slice(0, index + marker.length) + encodeURIComponent(url.slice(index + marker.length));
}

function fetchPodcastData(callback) {
    $.ajax({
        url: BASE_URL + 'api/podcastlist',
        method: 'GET',
        headers: {
            'X-API-TOKEN': ""
        },
        success: function (data) {
            groupedSuggestions = data;
            if (callback) callback();
        },
        error: function (xhr) {
            console.error("Request failed:", xhr);
        }
    });
}

$(document).ready(function () {
    if (!$('#searchInput').length) {
        return;
    }

    fetchPodcastData(function () {
        $('#searchInput').on('input', function () {
            const value = $(this).val().toLowerCase();
            const $box = $('#suggestionBox');
            $box.empty();

            if (!value) {
                $box.addClass('d-none');
                return;
            }

            let found = false;

            for (const [segment, items] of Object.entries(groupedSuggestions)) {
                const filtered = items.filter(item => item.label.toLowerCase().includes(value));

                if (filtered.length > 0) {
                    found = true;
                    $box.append($('<div>').addClass('spin-suggest__group').text(segment));
                    filtered.forEach(item => {
                        $box.append(
                            $('<a>')
                                .addClass('spin-suggest__item')
                                .attr('href', BASE_URL + encodeSuggestionUrl(item.url))
                                .text(item.label)
                        );
                    });
                }
            }


            $box.toggleClass('d-none', !found);
        });
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.position-relative').length) {
            $('#suggestionBox').addClass('d-none');
        }
    });

    const menuElement = document.getElementById('navbarNav');
    const searchToggle = document.getElementById('navSearchToggle');

    if (menuElement && searchToggle && window.bootstrap) {
        const menu = bootstrap.Collapse.getOrCreateInstance(menuElement, {toggle: false});
        let focusSearchOnOpen = false;

        searchToggle.addEventListener('click', function () {
            if (menuElement.classList.contains('show')) {
                $('#searchInput').trigger('focus');
            } else {
                focusSearchOnOpen = true;
                menu.show();
            }
        });

        menuElement.addEventListener('shown.bs.collapse', function () {
            searchToggle.setAttribute('aria-expanded', 'true');
            if (focusSearchOnOpen) {
                focusSearchOnOpen = false;
                $('#searchInput').trigger('focus');
            }
        });

        menuElement.addEventListener('hidden.bs.collapse', function () {
            searchToggle.setAttribute('aria-expanded', 'false');
        });

        $('.spin-nav__scrim').on('click', function () {
            menu.hide();
        });
    }
});
