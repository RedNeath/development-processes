export default class Exercise {
  /**
   * @param {string} name
   * @param {string} progressState
   * @param {?number} theoreticalStartDate
   * @param {?number} theoreticalEndDate
   *
   * @returns {Exercise}
   */
  constructor(name, progressState, theoreticalStartDate, theoreticalEndDate) {
    this.name = name;
    this.progressState = progressState;
    this.theoreticalStartDate = theoreticalStartDate;
    this.theoreticalEndDate = theoreticalEndDate;
  }
}
