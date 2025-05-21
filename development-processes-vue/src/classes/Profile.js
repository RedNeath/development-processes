export default class Profile {
  /**
   * @param {string} names
   * @param {?string} position
   * @param {string} email
   * @param {string} phoneNumber
   * @param {string} profilePictureUri
   * @param {?string} websiteUri
   * @param {string} biography
   * @param {?ProfileLink[]} links
   * @param {boolean} isThirdPartyProfile
   */
  constructor(
    names,
    position,
    email,
    phoneNumber,
    profilePictureUri,
    websiteUri,
    biography,
    links,
    isThirdPartyProfile
  ) {
    this.names = names;
    this.position = position;
    this.email = email;
    this.phoneNumber = phoneNumber;
    this.profilePictureUri = profilePictureUri;
    this.websiteUri = websiteUri;
    this.biography = biography;
    this.links = links;
    this.isThirdPartyProfile = isThirdPartyProfile;
  }
}
