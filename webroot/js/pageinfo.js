/**
 * This class is to get information about current page
 */

class PageInfo {

    static getCurrentUri() {

        const currentUrl = window.location.href || $("meta[name='webpage']").attr('content');

        return {
            default: () => {
                return currentUrl
            },
            withOutParams: () => {
                const url = new URL(currentUrl);
                url.search = '';
                return url.toString();
            }
        }
    }

    static getCsrfToken() {
        return $('meta[name="csrfToken"]').attr('content');
    }

    static getLang() {
        const htmlElement = document.querySelector('html');
        return htmlElement.getAttribute('lang');
    }

    static getWebOrigin() {
        return $("meta[name='web-origin']").attr('content');
    }
}
