#include <stdio.h>
#include <conio.h>
#include <math.h>

// Define the function to be integrated: f(x) = 1 / (1 + x^2)
float f(float x) {
    return 1 / (1 + x * x);
}

int main() {
    int n, i;
    float a, b, h, x, sum, integral;

    // Input interval limits
    printf("Enter lower limit: ");
    scanf("%f", &a);
    printf("Enter upper limit: ");
    scanf("%f", &b);

    // Input the number of subintervals (must be even for Simpson's 1/3 rule)
    printf("Enter number of subintervals: ");
    scanf("%d", &n);

    // Validation check
    if (n % 2 != 0) {
        printf("Number of subintervals must be even!\n");
        return 0;
    }

    // Step size calculation
    h = (b - a) / n;

    // Initial sum with boundary values
    sum = f(a) + f(b);

    // Loop for internal nodes
    for (i = 1; i < n; i++) {
        x = a + i * h;
        if (i % 2 == 0) {
            sum = sum + 2 * f(x); // Even positions multiplied by 2
        } else {
            sum = sum + 4 * f(x); // Odd positions multiplied by 4
        }
    }

    // Final integral calculation
    integral = (h / 3) * sum;

    // Displaying result
    printf("Value of integration = %.4f\n", integral);

    return 0;
}

