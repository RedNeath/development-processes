export default class AccessToken {
  /**
   * @param {Object} attributes
   * @param {String} attributes.accessToken
   * @param {Number} attributes.expiryDate
   *
   * @returns {AccessToken}
   */
  constructor(attributes) {
    this.accessToken = attributes.accessToken;
    this.expiryDate = attributes.expiryDate;
  }
}
