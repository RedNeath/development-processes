export default class GoogleAuthentication {
  /**
   * @param {Object} attributes
   * @param {String} attributes.authenticationUrl
   */
  constructor(attributes) {
    this.authenticationUrl = attributes.authenticationUrl;
  }
}
