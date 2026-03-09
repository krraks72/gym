$(document).ready(function() {

    /**
     * The `localeDefault` variable represents the default locale settings for a date picker.
     *
     * It includes the following properties:
     *
     * - `today` (string): The label for today's date.
     * - `clear` (string): The label for the clear button.
     * - `dateFormat` (string): The format string for the date display. It uses the following tokens:
     *    - `yyyy`: full year (e.g., 2021)
     *    - `MM`: month with leading zero (e.g., 03)
     *    - `dd`: day with leading zero (e.g., 09)
     * - `timeFormat` (string): The format string for the time display. It uses the following tokens:
     *    - `hh`: hours with leading zero (e.g., 08)
     *    - `ii`: minutes with leading zero (e.g., 04)
     *    - `aa`: AM/PM indicator (e.g., PM)
     * - `firstDay` (number): The index of the first day of the week (0-6, where 0 is Sunday).
     *
     * @type {Object}
     */
    let localeDefault = {
        today: 'Today',
        clear: 'Clear',
        dateFormat: 'yyyy-MM-dd',
        timeFormat: 'hh:ii aa',
        firstDay: 1
    };

    /**
     * Represents the variable "birthday" that stores a reference to a DOM element with the id "birthday".
     *
     * @type {Object}
     * @name birthday
     * @memberOf global
     * @property {jQuery} - A jQuery object representing the DOM element with the id "birthday".
     */
    const birthday = $('#birthday');

    /**
     * Variable data provides parsed data from birthday attribute of HTML element.
     * @type {Object}
     * @property {Array.<string>} days - Array of full names for each day of the week.
     * @property {Array.<string>} daysShort - Array of abbreviated names for each day of the week.
     * @property {Array.<string>} daysMin - Array of minimum names for each day of the week.
     * @property {Array.<string>} months - Array of full names for each month.
     * @property {Array.<string>} monthsShort - Array of abbreviated names for each month.
     */
    let data = {
        days: JSON.parse(birthday.attr('data-days')),
        daysShort: JSON.parse(birthday.attr('data-days-short')),
        daysMin: JSON.parse(birthday.attr('data-days-min')),
        months: JSON.parse(birthday.attr('data-months')),
        monthsShort: JSON.parse(birthday.attr('data-months-short')),
    };

    /**
     * Sets the default locale for the application.
     *
     * @param {string} locale - The default locale code.
     */
    localeDefault = {...localeDefault, ...data};

    /**
     * Instance AirDatepicker class to render custom calendar
     */
    new AirDatepicker('#birthday', {
        locale: localeDefault,
        autoClose: true,
    });

    // console.log(localeDefault);
});
