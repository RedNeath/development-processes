import DetailedExercise from "@/classes/DetailedExercise.js"
import Comment from "@/classes/Comment.js"
import apiClient from "./api-service/ApiClient";
import ApiDefinitionService from "./api-service/ApiDefinitionService";

/**
 * @param {string} exerciseName
 * @returns {Promise<DetailedExercise>}
 */
export async function getExerciseDetails(exerciseName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get(`/exercises/${exerciseName}`);
  apiDefinition.checkResponseConformity(apiResponse);

  let comments = [];
  apiResponse.data.comments.forEach(cmt => comments.push(new Comment(
    cmt.author,
    cmt.comment
  )))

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
    comments,
  );
}

/**
 * @param {string} exerciseName
 * @returns {Promise<void>}
 */
export async function startExercise(exerciseName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.patch(`/exercises/${exerciseName}/start`);
  apiDefinition.checkResponseConformity(apiResponse);
}

/**
 * @param {string} exerciseName
 * @returns {Promise<void>}
 */
export async function completeExercise(exerciseName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.patch(`/exercises/${exerciseName}/complete`);
  apiDefinition.checkResponseConformity(apiResponse);
}

/**
 * @param {string} exerciseName
 * @param {string} comment
 * @returns {Promise<void>}
 */
export async function addComment(exerciseName, comment) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.post(`/exercises/${exerciseName}/add-comment`, comment);
  apiDefinition.checkResponseConformity(apiResponse);
}
