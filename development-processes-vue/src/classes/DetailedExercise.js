export default class DetailedExercise {
  /**
   * @param {string} title
   * @param {string} description
   * @param {string} parentModule
   * @param {string} duration
   * @param {string} resourceLink
   * @param {string} progressState
   * @param {?number} theoreticalStartDate
   * @param {?number} theoreticalEndDate
   * @param {?number} practicalStartDate
   * @param {?number} practicalEndDate
   * @param {string} type
   * @param {Comment[]} comments
   *
   * @returns {DetailedExercise}
   */
  constructor(
    title,
    description,
    parentModule,
    duration,
    resourceLink,
    progressState,
    theoreticalStartDate,
    theoreticalEndDate,
    practicalStartDate,
    practicalEndDate,
    type,
    comments,
  ) {
    this.title = title;
    this.description = description;
    this.parentModule = parentModule;
    this.duration = duration;
    this.resourceLink = resourceLink;
    this.progressState = progressState;
    this.theoreticalStartDate = theoreticalStartDate;
    this.theoreticalEndDate = theoreticalEndDate;
    this.practicalStartDate = practicalStartDate;
    this.practicalEndDate = practicalEndDate;
    this.type = type;
    this.comments = comments;
  }
}
