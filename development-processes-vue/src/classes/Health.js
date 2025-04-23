export default class Health {
  /**
   * @param {string} message
   * @param {string} path
   *
   * @returns {Health}
   */
  constructor(
    message,
    path
  ) {
    this.message = message;
    this.path = path;
  }
}
