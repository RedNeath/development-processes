import ApiDefinitionService from "@/services/api-service/ApiDefinitionService.js";
import apiClient from "@/services/api-service/ApiClient.js";
import Profile from "@/classes/Profile.js";

/**
 * @returns {Promise<Profile>}
 */
export async function getMyProfile() {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get(`/profiles/my-profile`);
  apiDefinition.checkResponseConformity(apiResponse);

  return new Profile(
    apiResponse.data.names,
    apiResponse.data.position,
    apiResponse.data.email,
    apiResponse.data.phoneNumber,
    apiResponse.data.profilePictureUri,
    apiResponse.data.websiteUri,
    apiResponse.data.biography,
    apiResponse.data.links,
    apiResponse.data.isThirdPartyProfile
  );
}

/**
 * @returns {Promise<Profile>}
 */
export async function getProfile(profileName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get(`/profiles/${profileName}`);
  apiDefinition.checkResponseConformity(apiResponse);

  return new Profile(
    apiResponse.data.names,
    apiResponse.data.position,
    apiResponse.data.email,
    apiResponse.data.phoneNumber,
    apiResponse.data.profilePictureUri,
    apiResponse.data.websiteUri,
    apiResponse.data.biography,
    apiResponse.data.links,
    apiResponse.data.isThirdPartyProfile
  );
}

/**
 * @param {Profile} profile
 * @returns {Promise<void>}
 */
export async function updateMyProfile(profile) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.put(`/profiles/my-profile`, profile);
  apiDefinition.checkResponseConformity(apiResponse);
}
