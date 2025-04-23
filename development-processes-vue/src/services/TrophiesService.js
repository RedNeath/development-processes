import ApiDefinitionService from "@/services/api-service/ApiDefinitionService.js";
import apiClient from "@/services/api-service/ApiClient.js";
import Trophy from "@/classes/Trophy.js";

/**
 * @returns {Promise<Trophy[]>}
 */
export async function getTrophies() {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get(`/trophies`);
  apiDefinition.checkResponseConformity(apiResponse);

  let trophies = [];
  apiResponse.data.forEach(tpy => trophies.push(new Trophy(
    tpy.id,
    tpy.name,
    new Date(tpy.earningDate * 1000),
    tpy.type
  )));

  return trophies;
}
