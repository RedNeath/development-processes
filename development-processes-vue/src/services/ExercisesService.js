import DetailedExercise from "@/classes/DetailedExercise.js"
import apiClient from "./api-service/ApiClient";
import ApiDefinitionService from "./api-service/ApiDefinitionService";

export async function getExerciseDetails(exerciseName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get(`/exercises/${exerciseName}`);
  apiDefinition.checkResponseConformity(apiResponse);

  return new DetailedExercise(
    apiResponse.data.title,
    apiResponse.data.description,
    apiResponse.data.parentModule,
    apiResponse.data.duration,
    apiResponse.data.resourceLink,
    apiResponse.data.progressState,
    apiResponse.data.theoreticalStartDate,
    apiResponse.data.theoreticalEndDate,
    apiResponse.data.practicalStartDate,
    apiResponse.data.practicalEndDate,
    apiResponse.data.type,
  );
}

export async function startExercise(exerciseName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.patch(`/exercises/${exerciseName}/start`);
  apiDefinition.checkResponseConformity(apiResponse);
}

export async function completeExercise(exerciseName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.patch(`/exercises/${exerciseName}/complete`);
  apiDefinition.checkResponseConformity(apiResponse);
}
