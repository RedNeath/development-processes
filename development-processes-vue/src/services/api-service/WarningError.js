export default class WarningError extends Error {
  /**
   * @param {?String} message
   */
  constructor(message) {
    super(message);
  }
}
