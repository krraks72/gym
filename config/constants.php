<?php

const RESOURCES_LOCALES = ['en', 'es'];
const ALLOWED_EVENTS_SESSION_STATUS = ['edit', 'delete'];

const LOCALE_PATTERNS = 'en|es';

const DEFAULT_LOCALE = 'en';

const LOCALE_SPANISH = 'es';
const LOCALE_ENGLISH = 'en';

/**
 * Policy messages referer administrator users
 */
const POLICY_MESSAGE_ACTION_DENIED = 'Your user does not have permission to execute this resource.';
const POLICY_MESSAGE_UPDATE_SUPER_ADMIN = 'You cannot update the super administrator user.';
const POLICY_MESSAGE_DELETE_ONESELF = 'You cannot remove your own user.';
const POLICY_MESSAGE_DELETE_SUPER_ADMIN = 'You cannot remove the super administrator user.';
const POLICY_MESSAGE_DELETE_ADMIN_ROLE = 'You cannot remove the admin role.';

/**
 *
 */
const ROLE_NAME_EXISTS_MESSAGE = 'The role name you want to create already exists. Please use a different role name.';
const DOCUMENT_TYPE_NAME_EXISTS_MESSAGE = 'The name of the document type you are trying to set already exists. Please use a different document type name.';
const CLIENT_EMAIL_EXISTS_MESSAGE = 'The email you are trying to set already exists. Please use a different email.';
const TRAINER_EMAIL_EXISTS_MESSAGE = 'The trainer email you are trying to set already exists. Please use a different email.';
const CURRENCY_NAME_AND_CODE_EXISTS_MESSAGE = 'The name or currency code you are trying to set already exists. Please use a different name or currency code.';
const COURSE_NAME_EXISTS_MESSAGE = 'The class name you want to create already exists. Please use a different class name.';
const PLAN_NAME_EXISTS_MESSAGE = 'The plan name you want to create already exists. Please use a different plan name.';


/**
 *
 */
const DATA_SOURCE_DEFAULT = 'default';

/**
 *
 */
const ROLE_USERS_ASSOCIATED_CANNOT_DELETE = 'The role cannot be deleted because there are users associated with it.';
const DOCUMENT_TYPE_CLIENTS_ASSOCIATED_CANNOT_DELETE = 'The document type cannot be deleted because there are clients associated with it.';
const DOCUMENT_TYPE_TRAINERS_ASSOCIATED_CANNOT_DELETE = 'The document type cannot be deleted because there are trainers associated with it.';
const CURRENCY_ORDERS_ASSOCIATED_CANNOT_DELETE = 'The currency cannot be deleted because there are orders associated with it.';
const CURRENCY_INVOICES_ASSOCIATED_CANNOT_DELETE = 'The currency cannot be deleted because there are invoices associated with it.';
const INSCRIPTION_COURSES_ASSOCIATED_CANNOT_DELETE = 'The course cannot be deleted because there are inscriptions associated with it.';
const PLAN_BILLING_CYCLE_COURSE_COURSES_ASSOCIATED_CANNOT_DELETE = 'The course cannot be deleted because there are plan billing cycle courses associated with it.';
const PLAN_BILLING_CYCLES_PLAN_ASSOCIATED_CANNOT_DELETE = 'The plan cannot be deleted because there are plan billing cycles associated with it.';
const CANNOT_DELETE_INITIAL_CURRENCY_MESSAGE = 'You cannot delete the initial currency. To delete the currency, you must remove the subsequently created currencies.';
const COURSE_TRAINERS_ASSOCIATED_CANNOT_DELETE = 'The trainer cannot be deleted because there are courses associated with it.';
const ORDER_CLIENTS_ASSOCIATED_CANNOT_DELETE = 'The client cannot be deleted because there are orders associated with it.';
const COURSE_ENROLLMENT_CLIENTS_ASSOCIATED_CANNOT_DELETE = 'The client cannot be deleted because there are inscriptions associated with it.';
const SUBSCRIPTION_CLIENTS_ASSOCIATED_CANNOT_DELETE = 'The client cannot be deleted because there are subscriptions associated with it.';
const INVOICES_CLIENTS_ASSOCIATED_CANNOT_DELETE = 'The client cannot be deleted because there are invoices associated with it.';
const INVOICE_ITEM_CLIENTS_ASSOCIATED_CANNOT_DELETE = 'The client cannot be deleted because there are invoice items associated with it.';
const PLANS_COURSES_TAXES_ASSOCIATED_CANNOT_DELETE = 'The tax cannot be deleted because there are plans or courses associated with it.';

/**
 *
 */
const USERS_MODEL = 'Users';
const CLIENTS_MODEL = 'Clients';

/**
 *
 */
const SOCIAL_NETWORKS = ['facebook', 'instagram', 'twitter', 'youtube'];

/**
 *
 */
const IMAGE_NOT_EXIST_MESSAGE = 'The image does not exist at the specified location.';
const IMAGE_DELETE_SUCCESS_MESSAGE = 'The image was deleted successfully.';
const IMAGE_DELETE_FAILURE_MESSAGE = 'Unable to delete the image. Check permissions or try again.';

/**
 *
 */
const DEFAULT_TRAINER_IMAGE = '370x360.png';
const DEFAULT_COURSE_IMAGE = '370x255.png';

/**
 *
 */
const VALIDATOR_INVALID_INTEGER_MESSAGE = 'The provided value {0} must be an integer.';
const VALIDATOR_INVALID_BOOLEAN_MESSAGE = 'The {0} value must be a boolean.';
const VALIDATOR_INVALID_DECIMAL_MESSAGE = 'The provided value {0} must be decimal with any number of decimal places, including none.';
const VALIDATOR_FIELD_REQUIRED_MESSAGE = 'The {0} field is required.';
const VALIDATOR_FIELD_MAX_LENGTH_MESSAGE = 'The provided {0} value must be at most `{1}` characters long.';
const VALIDATOR_FIELD_MIN_LENGTH_MESSAGE = 'The provided {0} value must be at least `{1}` characters long.';
const VALIDATOR_NOT_EMPTY_STRING_MESSAGE = 'The field `{0}` cannot be left empty.';


/**
 *
 */
const CHARACTER_LENGTH_BETWEEN_MESSAGE = 'Length between {0} - {1} characters.';
const INTEGER_VALUE_RANGE_MESSAGE = 'Value must be between {0} and {1}.';
const DATE_FORMAT_VALIDATION_MESSAGE = 'Date with format YYYY-MM-DD';
const TIME_FORMAT_VALIDATION_MESSAGE = 'Time with format HH:MM';
const DEFAULT_CURRENCY_MESSAGE = 'Default currency is {0}';

/**
 *
 */
const MULTI_PURCHASE_DENIED_MESSAGE = 'We\'re sorry, you can\'t purchase more than one product simultaneously. Please complete the current purchase before adding another product to your cart.';
