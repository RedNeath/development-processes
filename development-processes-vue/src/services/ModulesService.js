import Module from "@/classes/DetailedModule.js";
import Exercise from "@/classes/Exercise.js"
import apiClient from "./api-service/ApiClient";
import ApiDefinitionService from "./api-service/ApiDefinitionService";

/**
 * @param {string} moduleName
 * @returns {Promise<DetailedModule>}
 */
export async function getModuleDetails(moduleName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get(`/modules/${moduleName}`);
  apiDefinition.checkResponseConformity(apiResponse);

  let data = apiResponse.data;
  let exercises = [];
  data.exercises.forEach(exc => exercises.push(new Exercise(exc.name, exc.progressState, exc.theoreticalStartDate, exc.theoreticalEndDate)));

  return new Module(data.name, data.image, exercises);
}
