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

  /**
   * @param {Exercise} otherExercise
   * @param {string} propertyName
   *
   * @returns {number} 1 si la propriété évaluée de `this` est supérieure à celle de `otherExercise`, 0 sinon.
   */
  compareTo(otherExercise, propertyName) {
    if (!['name', 'progressState', 'theoreticalStartDate', 'theoreticalEndDate'].includes(propertyName)) {
      throw new Error("Propriété non-incluse dans l'entité, ou non comparable : " + propertyName);
    }

    switch (propertyName) {
      case 'name':
        return this.compareNameTo(otherExercise);

      case 'progressState':
        return this.compareProgressStateTo(otherExercise);

      case 'theoreticalStartDate':
        return this.compareTheoreticalStartDateTo(otherExercise);

      case 'theoreticalEndDate':
        return this.compareTheoreticalEndDateTo(otherExercise);
    }
  }

  /**
   * @param {Exercise} otherExercise
   * @returns {number} 1 si name de `this` est supérieur à name de `otherExercise`, -1 sinon.
   */
  compareNameTo(otherExercise) {
    return (this.name > otherExercise.name) ? 1 : -1;
  }

  /**
   * @param {Exercise} otherExercise
   * @returns {number} 1 si progressState de `this` est supérieur à progressState de `otherExercise`, -1 sinon.
   */
  compareProgressStateTo(otherExercise) {
    let thisProgressStateValue, otherExerciseProgressStateValue;

    thisProgressStateValue = this.progressState === "Yet to be done" ? 0
      : this.progressState === "In progress" ? 1 : 2;
    otherExerciseProgressStateValue = otherExercise.progressState === "Yet to be done" ? 0
      : otherExercise.progressState === "In progress" ? 1 : 2;

    return (thisProgressStateValue > otherExerciseProgressStateValue) ? 1 : -1;
  }

  /**
   * @param {Exercise} otherExercise
   * @returns {number} 1 si theoreticalStartDate de `this` est supérieur à theoreticalStartDate de `otherExercise`, -1 sinon.
   */
  compareTheoreticalStartDateTo(otherExercise) {
    return (this.theoreticalStartDate > otherExercise.theoreticalStartDate) ? 1 : -1;
  }

  /**
   * @param {Exercise} otherExercise
   * @returns {number} 1 si theoreticalEndDate de `this` est supérieur à theoreticalEndDate de `otherExercise`, -1 sinon.
   */
  compareTheoreticalEndDateTo(otherExercise) {
    return (this.theoreticalEndDate > otherExercise.theoreticalEndDate) ? 1 : -1;
  }
}
