export default class WarningError extends Error {
  /**
   * @param {?String} message
   *
   * @returns {WarningError}
   */
  constructor(message) {
    super(message);
  }
}
