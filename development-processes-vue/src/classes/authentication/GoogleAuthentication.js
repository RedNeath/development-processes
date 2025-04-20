export default class GoogleAuthentication {
  /**
   * @param {Object} attributes
   * @param {String} attributes.authenticationUrl
   *
   * @returns {GoogleAuthentication}
   */
  constructor(attributes) {
    this.authenticationUrl = attributes.authenticationUrl;
  }
}
